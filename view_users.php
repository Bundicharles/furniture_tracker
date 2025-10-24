<?php
$page_title = "View Users";
$nav_color = "green-700";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
require 'db.php';
$users = $conn->query("SELECT id, username, role, created_at FROM users ORDER BY created_at DESC");
?>
<?php require 'header.php'; ?>

<h2 class="text-3xl font-semibold mb-6">Registered Users</h2>
<div class="overflow-x-auto bg-white rounded shadow">
<table class="min-w-full border-collapse">
<thead class="bg-green-700 text-white">
<tr>
<th class="px-4 py-2 border">ID</th>
<th class="px-4 py-2 border">Username</th>
<th class="px-4 py-2 border">Role</th>
<th class="px-4 py-2 border">Joined</th>
</tr>
</thead>
<tbody>
<?php if ($users->num_rows == 0): ?>
<tr><td colspan="4" class="text-center py-4 text-gray-500">No users found.</td></tr>
<?php else: ?>
<?php while ($u = $users->fetch_assoc()): ?>
<tr class="border-b">
<td class="px-4 py-2"><?= $u['id'] ?></td>
<td class="px-4 py-2"><?= htmlspecialchars($u['username']) ?></td>
<td class="px-4 py-2"><?= htmlspecialchars(ucfirst($u['role'])) ?></td>
<td class="px-4 py-2"><?= $u['created_at'] ?></td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</tbody>
</table>
</div>

<?php require 'footer.php'; ?>