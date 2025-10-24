<?php
$page_title = "Staff Dashboard";
$nav_color = "blue-700";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header('Location: index.php');
    exit();
}
require 'db.php';
$staff_id = $_SESSION['user_id'];
$message = "";

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_feedback'])) {
    $order_id = intval($_POST['order_id']);
    $feedback = trim($_POST['feedback']);
    $status = $_POST['status'] ?? 'Pending';

    $stmt = $conn->prepare("UPDATE orders SET feedback = ?, status = ? WHERE id = ? AND assigned_staff_id = ?");
    $stmt->bind_param('ssii', $feedback, $status, $order_id, $staff_id);
    if ($stmt->execute()) {
        $message = "<p class='text-green-700 font-semibold mb-3'>Feedback updated successfully!</p>";
    } else {
        $message = "<p class='text-red-700 font-semibold mb-3'>Error updating feedback: " . htmlspecialchars($conn->error) . "</p>";
    }
}

// Fetch staff orders
$orders = $conn->query("
    SELECT o.*, u.username AS customer_name
    FROM orders o
    JOIN users u ON o.customer_id = u.id
    WHERE o.assigned_staff_id = $staff_id
    ORDER BY o.created_at DESC
");
?>
<?php require 'header.php'; ?>

<h2 class="text-3xl font-semibold mb-6">Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>

<?= $message ?>

<h3 class="text-xl font-semibold mb-4">My Assigned Orders</h3>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full border-collapse">
<thead class="bg-blue-700 text-white">
<tr>
    <th class="p-2">Order ID</th>
    <th class="p-2">Customer</th>
    <th class="p-2">Furniture</th>
    <th class="p-2">Qty</th>
    <th class="p-2">Status</th>
    <th class="p-2">Feedback</th>
    <th class="p-2">Action</th>
</tr>
</thead>
<tbody>
<?php if ($orders->num_rows == 0): ?>
<tr><td colspan="7" class="text-center py-4 text-gray-500">No assigned orders yet.</td></tr>
<?php else: ?>
<?php while ($o = $orders->fetch_assoc()): ?>
<tr class="border-t">
<td class="p-2"><?= $o['id'] ?></td>
<td class="p-2"><?= htmlspecialchars($o['customer_name']) ?></td>
<td class="p-2"><?= htmlspecialchars($o['furniture_type']) ?></td>
<td class="p-2"><?= $o['quantity'] ?></td>
<td class="p-2 text-sm"><?= htmlspecialchars($o['status']) ?></td>
<td class="p-2 text-sm"><?= nl2br(htmlspecialchars($o['feedback'] ?? '-')) ?></td>
<td class="p-2">
<button class="bg-blue-600 text-white px-3 py-1 rounded" onclick="openFeedbackModal(<?= $o['id'] ?>, '<?= htmlspecialchars($o['status']) ?>', `<?= htmlspecialchars($o['feedback']) ?>`)">Update</button>
</td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</tbody>
</table>
</div>

<!-- Feedback Modal -->
<div id="feedbackModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
<form method="post" class="bg-white p-6 rounded w-96">
<h3 class="text-lg font-semibold mb-3 text-blue-700">Update Feedback</h3>
<input type="hidden" name="order_id" id="order_id">
<label class="block mb-2">Status</label>
<select name="status" id="status" class="w-full border p-2 rounded mb-3">
<option>Pending</option>
<option>In Progress</option>
<option>Completed</option>
</select>

<label class="block mb-2">Feedback</label>
<textarea name="feedback" id="feedback" rows="4" class="w-full border p-2 rounded mb-4" placeholder="Write feedback or progress details..."></textarea>

<div class="flex justify-end gap-2">
<button type="button" onclick="closeModal()" class="bg-gray-400 text-white px-3 py-1 rounded">Cancel</button>
<button type="submit" name="update_feedback" class="bg-blue-700 text-white px-3 py-1 rounded">Save</button>
</div>
</form>
</div>

<script>
function openFeedbackModal(orderId, status, feedback) {
    document.getElementById('order_id').value = orderId;
    document.getElementById('status').value = status;
    document.getElementById('feedback').value = feedback || '';
    document.getElementById('feedbackModal').classList.remove('hidden');
}
function closeModal() {
    document.getElementById('feedbackModal').classList.add('hidden');
}
</script>

<?php require 'footer.php'; ?>