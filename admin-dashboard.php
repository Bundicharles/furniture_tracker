<?php
$page_title = "Admin Dashboard";
$nav_color = "green-700";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
require 'db.php';
?>
<?php require 'header.php'; ?>
<h2 class="text-3xl font-semibold mb-6">Welcome, Admin <?= htmlspecialchars($_SESSION['username']) ?></h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
  <div class="bg-white p-6 rounded shadow">
    <h3 class="font-semibold text-gray-700">Manage Furniture</h3>
    <p class="mt-2 text-sm text-gray-600">Add, edit or remove items.</p>
    <a href="manage_furniture.php" class="inline-block mt-4 bg-green-600 text-white px-4 py-2 rounded">Open</a>
  </div>
  <div class="bg-white p-6 rounded shadow">
    <h3 class="font-semibold text-gray-700">View Users</h3>
    <p class="mt-2 text-sm text-gray-600">See registered users.</p>
    <a href="view_users.php" class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded">Open</a>
  </div>
  <div class="bg-white p-6 rounded shadow">
    <h3 class="font-semibold text-gray-700">Orders</h3>
    <p class="mt-2 text-sm text-gray-600">View and assign orders.</p>
    <a href="view_orders.php" class="inline-block mt-4 bg-yellow-500 text-white px-4 py-2 rounded">Open</a>
  </div>
</div>
<?php require 'footer.php'; ?>