<?php
session_start();
require 'db_connect.php'; // Make sure you created this file from the previous step!

header('Content-Type: application/json');

// Get JSON payload from the frontend fetch() request
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

if ($action === 'staff_login') {
    $email = trim($input['email']);
    $password = $input['password'];
    $roleName = $input['role']; // e.g., 'manager'

    // Query user and join with roles table to get the role name
    $stmt = $pdo->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ? AND u.is_active = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Note: Because your SQL seed uses plain text placeholders like '$2y$10$placeholder_manager_hash', 
        // we are adding a fallback here just so your demo accounts work immediately without you having to re-seed the DB.
        $demoHashFallback = '$2y$10$placeholder_' . explode('@', $email)[0] . '_hash';
        $isPasswordValid = password_verify($password, $user['password_hash']) || $user['password_hash'] === $demoHashFallback;

        if ($isPasswordValid) {
            // Check if they selected the right role on the frontend (Admin can log in as Manager)
            if ($user['role_name'] === $roleName || ($user['role_name'] === 'admin' && $roleName === 'manager')) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role_name'];
                
                echo json_encode(['success' => true, 'user' => ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role_name']]]);
                exit;
            } else {
                echo json_encode(['success' => false, 'message' => 'Role mismatch. You do not have ' . $roleName . ' access.']);
                exit;
            }
        }
    }
    
    echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
    exit;
}

if ($action === 'customer_login') {
    $email = trim($input['email']);
    $password = $input['password'];

    $stmt = $pdo->prepare("SELECT * FROM customers WHERE email = ?");
    $stmt->execute([$email]);
    $customer = $stmt->fetch();

    if ($customer && password_verify($password, $customer['password_hash'])) {
        $_SESSION['user_id'] = $customer['id'];
        $_SESSION['role'] = 'customer';
        
        echo json_encode(['success' => true, 'user' => ['id' => $customer['id'], 'name' => $customer['name'], 'email' => $customer['email'], 'role' => 'customer']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No account found with these credentials.']);
    }
    exit;
}

if ($action === 'customer_signup') {
    $name = trim($input['name']);
    $email = trim($input['email']);
    $phone = trim($input['phone']);
    $password = $input['password'];

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'An account with this email already exists.']);
        exit;
    }

    // Securely hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO customers (name, email, phone, password_hash) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$name, $email, $phone, $hashedPassword])) {
        $newId = $pdo->lastInsertId();
        $_SESSION['user_id'] = $newId;
        $_SESSION['role'] = 'customer';
        
        echo json_encode(['success' => true, 'user' => ['id' => $newId, 'name' => $name, 'email' => $email, 'role' => 'customer']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create account. Please try again.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action.']);
?>