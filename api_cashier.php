<?php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

try {
    // 1. Get Live Menu
    if ($action === 'get_menu') {
        $stmt = $pdo->query("SELECT id, name, category, emoji, price, stock, low_stock_threshold as minStock FROM inventory_items WHERE item_type = 'menu' ORDER BY category ASC, name ASC");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }

    // 2. Process Checkout
    if ($action === 'checkout') {
        $cart = $input['cart'];
        $orderType = $input['orderType'];
        $paymentMethod = $input['paymentMethod'];
        $subtotal = (float)$input['subtotal'];
        $deliveryFee = (float)$input['deliveryFee'];
        $total = $subtotal + $deliveryFee;
        $amountTendered = isset($input['amountTendered']) ? (float)$input['amountTendered'] : null;
        $changeGiven = isset($input['changeGiven']) ? (float)$input['changeGiven'] : null;
        
        $status = ($orderType === 'Delivery') ? 'In Transit' : 'Completed';

        // Start Transaction
        $pdo->beginTransaction();

        // Step 1: Verify Stock BEFORE inserting anything
        foreach ($cart as $item) {
            $stmt = $pdo->prepare("SELECT stock FROM inventory_items WHERE id = ? FOR UPDATE");
            $stmt->execute([$item['id']]);
            $currentStock = $stmt->fetchColumn();
            
            if ($currentStock < $item['qty']) {
                $pdo->rollBack();
                echo json_encode(['success' => false, 'message' => "Insufficient stock for {$item['name']}. Only {$currentStock} left."]);
                exit;
            }
        }

        // Step 2: Create Order
        $stmtOrder = $pdo->prepare("INSERT INTO orders (processed_by, order_type, status, payment_method, subtotal, total, amount_tendered, change_given) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmtOrder->execute([$_SESSION['user_id'], $orderType, $status, $paymentMethod, $subtotal, $total, $amountTendered, $changeGiven]);
        $orderId = $pdo->lastInsertId();

        // Step 3: Insert Order Items (MySQL Triggers will handle inventory deduction automatically!)
        $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, item_id, item_name, unit_price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($cart as $item) {
            $itemSub = (float)$item['price'] * (int)$item['qty'];
            $stmtItem->execute([$orderId, $item['id'], $item['name'], $item['price'], $item['qty'], $itemSub]);
        }

        // Commit Transaction
        $pdo->commit();
        
        // Return data for the receipt
        echo json_encode([
            'success' => true, 
            'order_id' => $orderId, 
            'date' => date('Y-m-d\TH:i:sP'),
            'status' => $status
        ]);
        exit;
    }

    // 3. Void Transaction
    if ($action === 'void_transaction') {
        $orderId = $input['order_id'];
        $reason = trim($input['reason']);

        $pdo->beginTransaction();

        // Check if order exists and isn't already cancelled
        $stmt = $pdo->prepare("SELECT status FROM orders WHERE id = ? FOR UPDATE");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();

        if (!$order) {
            echo json_encode(['success' => false, 'message' => 'Transaction not found.']);
            exit;
        }
        if ($order['status'] === 'Cancelled') {
            echo json_encode(['success' => false, 'message' => 'Transaction is already voided.']);
            exit;
        }

        // Update Order Status (MySQL Triggers will handle inventory restoration automatically!)
        $stmtUpdate = $pdo->prepare("UPDATE orders SET status = 'Cancelled', void_reason = ?, cancelled_at = NOW(), cancelled_by = ? WHERE id = ?");
        $stmtUpdate->execute([$reason, $_SESSION['user_id'], $orderId]);

        // If a delivery exists for this order, mark it as Failed/Cancelled
        $pdo->prepare("UPDATE deliveries SET status = 'Failed' WHERE order_id = ?")->execute([$orderId]);

        // Update sales_transactions table if it exists
        $pdo->prepare("UPDATE sales_transactions SET status = 'Cancelled' WHERE order_id = ?")->execute([$orderId]);

        $pdo->commit();
        echo json_encode(['success' => true]);
        exit;
    }

    // 4. Get My Recent Transactions (For Cashier View)
    if ($action === 'get_my_transactions') {
        $stmt = $pdo->prepare("SELECT order_id as id, items_summary as items, total, status, transacted_at as timestamp FROM sales_transactions WHERE processed_by = ? ORDER BY transacted_at DESC LIMIT 20");
        $stmt->execute([$_SESSION['user_id']]);
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>