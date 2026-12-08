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

    // 1. Get Staff (Users + Roles)
    $stmtStaff = $pdo->query("
        SELECT u.id, u.name, u.email, r.name as role 
        FROM users u 
        JOIN roles r ON u.role_id = r.id 
        WHERE u.is_active = 1 
        ORDER BY r.id ASC, u.name ASC
    ");
    $data['staff'] = $stmtStaff->fetchAll();

    // 2. Get Customers
    $stmtCust = $pdo->query("
        SELECT id, name, email, phone, created_at 
        FROM customers 
        ORDER BY created_at DESC
    ");
    $data['customers'] = $stmtCust->fetchAll();

    echo json_encode(['success' => true, 'data' => $data]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>