<?php
include 'config.php';

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (empty($data['id']) || empty($data['password'])) {
    echo json_encode(['success' => false, 'message' => 'User ID and password are required']);
    exit;
}

// Hash password
$hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

// Update password
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
if ($stmt->execute([$hashedPassword, $data['id']])) {
    echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update password']);
}
?>