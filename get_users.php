<?php
include 'config.php';

// Get all users (without passwords)
$stmt = $pdo->query("SELECT id, username, email, full_name, phone, created_at, is_admin FROM users ORDER BY id");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'users' => $users
]);
?>