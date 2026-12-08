<?php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $data = [];

    // 1. Today's Completed Sales
    $stmt = $pdo->query("SELECT COALESCE(SUM(total), 0) as total_amount, COUNT(id) as total_count FROM orders WHERE DATE(created_at) = CURDATE() AND status = 'Completed'");
    $data['today'] = $stmt->fetch();

    // 2. All-Time Revenue
    $stmt = $pdo->query("SELECT COALESCE(SUM(total), 0) as total_revenue FROM orders WHERE status = 'Completed'");
    $data['total_revenue'] = $stmt->fetchColumn();

    // 3. Cancelled Today
    $stmt = $pdo->query("SELECT COALESCE(SUM(total), 0) as total_amount, COUNT(id) as total_count FROM orders WHERE DATE(created_at) = CURDATE() AND status = 'Cancelled'");
    $data['cancelled'] = $stmt->fetch();

    // 4. Payment Breakdown (Today)
    $stmt = $pdo->query("SELECT payment_method, COALESCE(SUM(total), 0) as total_amount FROM orders WHERE DATE(created_at) = CURDATE() AND status = 'Completed' GROUP BY payment_method");
    $data['payments'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    // 5. Purchase Orders Summary
    $stmt = $pdo->query("SELECT status, COUNT(id) as total_count FROM purchase_orders GROUP BY status");
    $data['po_summary'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    // 6. Low Stock Alerts
    $stmt = $pdo->query("SELECT name, stock, low_stock_threshold as minStock, unit, item_type as type FROM inventory_items WHERE stock <= low_stock_threshold ORDER BY stock ASC");
    $data['low_stock'] = $stmt->fetchAll();

    // 7. Inventory Monitor (Top 5 Ingredients)
    $stmt = $pdo->query("SELECT name, stock, max_stock as max, unit FROM inventory_items WHERE item_type = 'ingredient' ORDER BY name ASC LIMIT 5");
    $data['inventory_monitor'] = $stmt->fetchAll();

    // 8. Recent Transactions (using your View)
    $stmt = $pdo->query("SELECT order_id as id, order_type as type, payment_method as paymentMethod, status, total, order_date as timestamp FROM vw_sales_summary ORDER BY order_date DESC LIMIT 8");
    $data['recent_transactions'] = $stmt->fetchAll();

    echo json_encode(['success' => true, 'data' => $data]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>