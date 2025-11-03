<?php
include 'config.php';

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (empty($data['id']) || empty($data['email']) || empty($data['full_name'])) {
    echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
    exit;
}

// Check if email is already taken by another user
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt->execute([$data['email'], $data['id']]);
if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already taken by another user']);
    exit;
}

// Prepare update query
$sql = "UPDATE users SET email = ?, full_name = ?, phone = ?";
$params = [$data['email'], $data['full_name'], $data['phone']];

// Update password if provided
if (!empty($data['password'])) {
    $sql .= ", password = ?";
    $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
}

$sql .= " WHERE id = ?";
$params[] = $data['id'];

// Execute update
$stmt = $pdo->prepare($sql);
if ($stmt->execute($params)) {
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update profile']);
}
?>