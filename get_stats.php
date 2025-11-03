<?php
include 'config.php';

// Get total users count
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get admin users count
$stmt = $pdo->query("SELECT COUNT(*) as admin_count FROM users WHERE is_admin = 1");
$adminUsers = $stmt->fetch(PDO::FETCH_ASSOC)['admin_count'];

// Get regular users count
$regularUsers = $totalUsers - $adminUsers;

// Get recent users (last 5)
$stmt = $pdo->query("SELECT username, email, created_at, is_admin FROM users ORDER BY created_at DESC LIMIT 5");
$recentUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'total_users' => $totalUsers,
    'admin_users' => $adminUsers,
    'regular_users' => $regularUsers,
    'recent_users' => $recentUsers
]);
?>