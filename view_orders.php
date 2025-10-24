<?php
$page_title = "Manage Orders";
$nav_color = "green-700";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
require 'db.php';

$error = $success = '';

// Handle assignment or status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_staff'])) {
    $order_id = intval($_POST['order_id']);
    $staff_id = intval($_POST['staff_id']);
    $status = $_POST['status'] ?? 'Pending';

    $stmt = $conn->prepare("UPDATE orders SET assigned_staff_id = ?, status = ? WHERE id = ?");
    $stmt->bind_param('isi', $staff_id, $status, $order_id);
    if ($stmt->execute()) {
        $success = "Order updated successfully.";
    } else {
        $error = "Error updating order: " . $conn->error;
    }
}

// Handle admin reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_reply'])) {
    $order_id = intval($_POST['order_id']);
    $reply = trim($_POST['admin_reply']);

    $stmt = $conn->prepare("UPDATE orders SET admin_reply = ? WHERE id = ?");
    $stmt->bind_param('si', $reply, $order_id);
    if ($stmt->execute()) {
        $success = "Admin reply added successfully.";
    } else {
        $error = "Error adding reply: " . $conn->error;
    }
}

// Fetch orders and staff
$orders = $conn->query("
    SELECT o.*, 
           u.username AS customer_name, 
           s.username AS staff_name
    FROM orders o
    JOIN users u ON o.customer_id = u.id
    LEFT JOIN users s ON o.assigned_staff_id = s.id
    ORDER BY o.created_at DESC
");

$staff = $conn->query("SELECT id, username FROM users WHERE role = 'staff'"); 
?>
<?php require 'header.php'; ?>

<h2 class="text-3xl font-semibold mb-6">Manage Orders</h2>
<?php if ($success): ?><p class="text-green-700 mb-4"><?= htmlspecialchars($success) ?></p><?php endif; ?>
<?php if ($error): ?><p class="text-red-600 mb-4"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<div class="overflow-x-auto bg-white rounded shadow">
<table class="min-w-full border-collapse">
<thead class="bg-green-700 text-white">
<tr>
    <th class="px-4 py-2 border">Order ID</th>
    <th class="px-4 py-2 border">Customer</th>
    <th class="px-4 py-2 border">Type</th>
    <th class="px-4 py-2 border">Qty</th>
    <th class="px-4 py-2 border">Staff</th>
    <th class="px-4 py-2 border">Status</th>
    <th class="px-4 py-2 border">Feedback</th>
    <th class="px-4 py-2 border">Admin Reply</th>
    <th class="px-4 py-2 border">Details</th>
    <th class="px-4 py-2 border">Actions</th>
</tr>
</thead>
<tbody>
<?php if ($orders->num_rows == 0): ?>
<tr><td colspan="10" class="text-center py-4 text-gray-500">No orders yet.</td></tr>
<?php else: ?>
<?php while ($o = $orders->fetch_assoc()): ?>
<tr class="border-b hover:bg-gray-50 transition">
<td class="px-4 py-2"><?= $o['id'] ?></td>
<td class="px-4 py-2"><?= htmlspecialchars($o['customer_name']) ?></td>
<td class="px-4 py-2"><?= htmlspecialchars($o['furniture_type']) ?></td>
<td class="px-4 py-2"><?= $o['quantity'] ?></td>
<td class="px-4 py-2"><?= $o['staff_name'] ?: '-' ?></td>
<td class="px-4 py-2"><?= htmlspecialchars($o['status']) ?></td>

<!-- Staff Feedback -->
<td class="px-4 py-2 text-sm text-gray-700">
    <?php if (!empty($o['feedback'])): ?>
        <div class="bg-gray-100 p-2 rounded mb-2">
            <strong class="text-blue-700">Staff:</strong><br>
            <?= nl2br(htmlspecialchars($o['feedback'])) ?>
        </div>
    <?php else: ?>
        <span class="italic text-gray-400">No feedback yet</span>
    <?php endif; ?>
</td>

<!-- Admin Reply -->
<td class="px-4 py-2 text-sm text-gray-700">
    <?php if (!empty($o['admin_reply'])): ?>
        <div class="bg-green-50 border border-green-300 p-2 rounded mb-2">
            <strong class="text-green-700">Admin:</strong><br>
            <?= nl2br(htmlspecialchars($o['admin_reply'])) ?>
        </div>
    <?php else: ?>
        <span class="italic text-gray-400">No reply yet</span>
    <?php endif; ?>

    <button class="bg-yellow-600 text-white px-3 py-1 rounded text-xs hover:bg-yellow-700 mt-2"
            onclick="openReplyModal(<?= $o['id'] ?>, `<?= htmlspecialchars($o['admin_reply'] ?? '') ?>`)">
        Add/Update Reply
    </button>
</td>

<td class="px-4 py-2 text-sm"><?= htmlspecialchars($o['details']) ?></td>

<td class="px-4 py-2">
<button class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700"
onclick="openAssignModal(<?= $o['id'] ?>, '<?= htmlspecialchars($o['status']) ?>')">Assign</button>
</td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</tbody>
</table>
</div>

<!-- Assign Modal -->
<div id="assignModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
<form method="post" class="bg-white p-6 rounded w-96 shadow-lg">
<h3 class="text-lg font-semibold mb-3 text-blue-700">Assign Staff / Update Status</h3>
<input type="hidden" name="order_id" id="assign_order_id">

<label class="block mb-2">Select Staff</label>
<select name="staff_id" class="w-full border p-2 rounded mb-3" required>
<option value="">-- Select --</option>
<?php
mysqli_data_seek($staff, 0);
while ($s = $staff->fetch_assoc()):
?>
<option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['username']) ?></option>
<?php endwhile; ?>
</select>

<label class="block mb-2">Status</label>
<select name="status" id="assign_status" class="w-full border p-2 rounded mb-3">
<option>Pending</option>
<option>In Progress</option>
<option>Completed</option>
</select>

<div class="flex justify-end gap-2">
<button type="button" onclick="closeAssignModal()" class="bg-gray-400 text-white px-3 py-1 rounded">Cancel</button>
<button type="submit" name="assign_staff" class="bg-blue-600 text-white px-3 py-1 rounded">Save</button>
</div>
</form>
</div>

<!-- Admin Reply Modal -->
<div id="replyModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
<form method="post" class="bg-white p-6 rounded w-96 shadow-lg">
<h3 class="text-lg font-semibold mb-3 text-green-700">Admin Reply / Management Note</h3>
<input type="hidden" name="order_id" id="reply_order_id">

<label class="block mb-2">Your Reply</label>
<textarea name="admin_reply" id="reply_text" rows="4" class="w-full border p-2 rounded mb-4"
placeholder="Write your management note or follow-up message..."></textarea>

<div class="flex justify-end gap-2">
<button type="button" onclick="closeReplyModal()" class="bg-gray-400 text-white px-3 py-1 rounded">Cancel</button>
<button type="submit" name="add_reply" class="bg-green-600 text-white px-3 py-1 rounded">Save</button>
</div>
</form>
</div>

<script>
function openAssignModal(orderId, status) {
    document.getElementById('assign_order_id').value = orderId;
    document.getElementById('assign_status').value = status;
    document.getElementById('assignModal').classList.remove('hidden');
}
function closeAssignModal() {
    document.getElementById('assignModal').classList.add('hidden');
}

function openReplyModal(orderId, reply) {
    document.getElementById('reply_order_id').value = orderId;
    document.getElementById('reply_text').value = reply || '';
    document.getElementById('replyModal').classList.remove('hidden');
}
function closeReplyModal() {
    document.getElementById('replyModal').classList.add('hidden');
}
</script>

<?php require 'footer.php'; ?>