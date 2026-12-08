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
    // ── INGREDIENTS ────────────────────────────────────────────────────────
    if ($action === 'get_ingredients') {
        $stmt = $pdo->query("SELECT * FROM inventory_items WHERE item_type = 'ingredient' ORDER BY name ASC");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }
    
    if ($action === 'save_ingredient') {
        $id = $input['id'] ?? null;
        $name = trim($input['name']);
        $cat = $input['category'];
        $unit = $input['unit'];
        $stock = (float)$input['stock'];
        $max = (float)$input['max_stock'];
        $min = (float)$input['low_stock_threshold'];

        if ($id) {
            $stmt = $pdo->prepare("UPDATE inventory_items SET name=?, category=?, unit=?, stock=?, max_stock=?, low_stock_threshold=? WHERE id=?");
            $stmt->execute([$name, $cat, $unit, $stock, $max, $min, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO inventory_items (name, category, unit, stock, max_stock, low_stock_threshold, item_type) VALUES (?, ?, ?, ?, ?, ?, 'ingredient')");
            $stmt->execute([$name, $cat, $unit, $stock, $max, $min]);
        }
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'delete_ingredient') {
        $stmt = $pdo->prepare("DELETE FROM inventory_items WHERE id=?");
        $stmt->execute([$input['id']]);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'restock_ingredient') {
        $stmt = $pdo->prepare("UPDATE inventory_items SET stock = stock + ? WHERE id=?");
        $stmt->execute([$input['qty'], $input['id']]);
        echo json_encode(['success' => true]);
        exit;
    }

    // ── MENU ITEMS ─────────────────────────────────────────────────────────
    if ($action === 'get_menu') {
        $stmt = $pdo->query("SELECT * FROM inventory_items WHERE item_type = 'menu' ORDER BY category ASC, name ASC");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }

    if ($action === 'save_menu_item') {
        $id = $input['id'] ?? null;
        $name = trim($input['name']);
        $cat = $input['category'];
        $emoji = $input['emoji'];
        $price = (float)$input['price'];
        $stock = (int)$input['stock'];
        $min = (int)$input['low_stock_threshold'];
        $desc = trim($input['description']);

        if ($id) {
            $stmt = $pdo->prepare("UPDATE inventory_items SET name=?, category=?, emoji=?, price=?, stock=?, low_stock_threshold=?, description=? WHERE id=?");
            $stmt->execute([$name, $cat, $emoji, $price, $stock, $min, $desc, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO inventory_items (name, category, emoji, price, stock, low_stock_threshold, description, item_type) VALUES (?, ?, ?, ?, ?, ?, ?, 'menu')");
            $stmt->execute([$name, $cat, $emoji, $price, $stock, $min, $desc]);
        }
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'delete_menu_item') {
        $stmt = $pdo->prepare("DELETE FROM inventory_items WHERE id=?");
        $stmt->execute([$input['id']]);
        echo json_encode(['success' => true]);
        exit;
    }

    // ── PURCHASE ORDERS ────────────────────────────────────────────────────
    if ($action === 'get_suppliers') {
        $stmt = $pdo->query("SELECT id, name FROM suppliers ORDER BY name ASC");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }

    if ($action === 'get_pos') {
        $stmt = $pdo->query("
            SELECT po.*, s.name as supplier_name, u.name as creator_name 
            FROM purchase_orders po 
            LEFT JOIN suppliers s ON po.supplier_id = s.id 
            LEFT JOIN users u ON po.created_by = u.id 
            ORDER BY po.created_at DESC
        ");
        $pos = $stmt->fetchAll();
        
        foreach ($pos as &$po) {
            $itemStmt = $pdo->prepare("
                SELECT poi.*, i.name 
                FROM purchase_order_items poi 
                JOIN inventory_items i ON poi.item_id = i.id 
                WHERE poi.po_id = ?
            ");
            $itemStmt->execute([$po['id']]);
            $po['items'] = $itemStmt->fetchAll();
        }
        echo json_encode(['success' => true, 'data' => $pos]);
        exit;
    }

    if ($action === 'create_po') {
        $supplierId = $input['supplier_id'];
        $items = $input['items']; // Array of {item_id, qty}
        $poNumber = 'PO-' . time();

        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO purchase_orders (po_number, supplier_id, created_by) VALUES (?, ?, ?)");
        $stmt->execute([$poNumber, $supplierId, $_SESSION['user_id']]);
        $poId = $pdo->lastInsertId();

        $stmtItem = $pdo->prepare("INSERT INTO purchase_order_items (po_id, item_id, ordered_qty, received_qty) VALUES (?, ?, ?, 0)");
        foreach ($items as $item) {
            $stmtItem->execute([$poId, $item['item_id'], $item['qty']]);
        }

        $pdo->commit();
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'receive_po') {
        $poId = $input['po_id'];
        $receivals = $input['receivals']; // Array of {poi_id, item_id, received_qty}

        $pdo->beginTransaction();

        $allDone = true;
        foreach ($receivals as $recv) {
            // Update PO Item
            $stmt = $pdo->prepare("UPDATE purchase_order_items SET received_qty = received_qty + ? WHERE id = ?");
            $stmt->execute([$recv['qty'], $recv['poi_id']]);

            // Add to inventory stock
            $stmtInv = $pdo->prepare("UPDATE inventory_items SET stock = stock + ? WHERE id = ?");
            $stmtInv->execute([$recv['qty'], $recv['item_id']]);

            // Check if fully received
            $chk = $pdo->prepare("SELECT ordered_qty, received_qty FROM purchase_order_items WHERE id = ?");
            $chk->execute([$recv['poi_id']]);
            $row = $chk->fetch();
            if ($row['received_qty'] < $row['ordered_qty']) {
                $allDone = false;
            }
        }

        // Check if ANY other items on this PO are still pending
        $chkAll = $pdo->prepare("SELECT ordered_qty, received_qty FROM purchase_order_items WHERE po_id = ?");
        $chkAll->execute([$poId]);
        foreach ($chkAll->fetchAll() as $row) {
            if ($row['received_qty'] < $row['ordered_qty']) $allDone = false;
        }

        $status = $allDone ? 'Completed' : 'Partially Received';
        $pdo->prepare("UPDATE purchase_orders SET status = ? WHERE id = ?")->execute([$status, $poId]);

        $pdo->commit();
        echo json_encode(['success' => true]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>