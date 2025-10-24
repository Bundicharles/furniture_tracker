<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';
$page_title = $page_title ?? (isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'Furniture Tracker');
$role_colors = [
    'admin' => 'green-700',
    'staff' => 'blue-700',
    'customer' => 'purple-700'
];
$color = $role_colors[$_SESSION['role']] ?? 'gray-700';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Furniture Tracker - <?= htmlspecialchars($page_title) ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
<nav class="bg-<?= $color ?> text-white px-6 py-4 flex justify-between items-center">
    <div class="text-xl font-bold">Furniture Tracker - <?= ucfirst($_SESSION['role'] ?? 'Guest') ?></div>
    <div class="space-x-4">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin-dashboard.php" class="nav-link">Dashboard</a>
            <a href="manage_furniture.php" class="nav-link">Manage Furniture</a>
            <a href="view_orders.php" class="nav-link">Orders</a>
            <a href="view_users.php" class="nav-link">Users</a>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'staff'): ?>
            <a href="staff-dashboard.php" class="nav-link">Dashboard</a>
            <a href="manage_furniture.php" class="nav-link">Manage Furniture</a>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
            <a href="customer-dashboard.php" class="nav-link">Dashboard</a>
            <a href="customer_view.php" class="nav-link">Browse Items</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php" class="btn-logout">Logout</a>
        <?php endif; ?>
    </div>
</nav>
<main class="flex-grow px-8 py-6 max-w-6xl mx-auto">