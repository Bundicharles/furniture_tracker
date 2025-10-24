<?php
$page_title = "Customer Dashboard";
$nav_color = "purple-700";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: index.php');
    exit();
}
require 'db.php';

$uid = $_SESSION['user_id'];
$error = $success = '';

// Handle order form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $ftype = trim($_POST['furniture_type'] ?? '');
    $qty = intval($_POST['quantity'] ?? 0);
    $details = trim($_POST['details'] ?? '');

    if ($customer_name && $phone && $location && $ftype && $qty > 0) {
        $stmt = $conn->prepare('INSERT INTO orders 
            (customer_id, customer_name, phone, location, furniture_type, quantity, details)
            VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssds', $uid, $customer_name, $phone, $location, $ftype, $qty, $details);
        if ($stmt->execute()) {
            $success = 'Order placed successfully.';
        } else {
            $error = 'Database error: ' . $conn->error;
        }
    } else {
        $error = 'Please fill in all required fields correctly.';
    }
}

// Fetch customer orders
$stmt = $conn->prepare('SELECT o.*, u2.username AS staff_name 
    FROM orders o 
    LEFT JOIN users u2 ON o.assigned_staff_id = u2.id 
    WHERE o.customer_id = ? 
    ORDER BY o.created_at DESC');
$stmt->bind_param('i', $uid);
$stmt->execute();
$orders = $stmt->get_result();
?>

<?php require 'header.php'; ?>
<h2 class="text-3xl font-semibold mb-6">Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>

<?php if ($error): ?>
    <p class="text-red-600 mb-4"><?= htmlspecialchars($error) ?></p>
<?php elseif ($success): ?>
    <p class="text-green-700 mb-4"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<div class="mb-8 p-4 border rounded bg-gray-50">
    <h2 class="text-xl font-semibold mb-4">Place New Order</h2>
    <form method="post" class="space-y-4" id="placeOrderForm">
        <div>
            <label class="block mb-1">Full Name</label>
            <input name="customer_name" type="text" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div>
            <label class="block mb-1">Phone Number</label>
            <input name="phone" type="text" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div>
            <label class="block mb-1">Delivery Location</label>
            <input name="location" type="text" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div>
            <label class="block mb-1">Furniture Type</label>
            <input name="furniture_type" type="text" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div>
            <label class="block mb-1">Quantity</label>
            <input name="quantity" type="number" min="1" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div>
            <label class="block mb-1">Additional Details</label>
            <textarea name="details" class="w-full px-3 py-2 border rounded"></textarea>
        </div>
        <button name="place_order" type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Submit Order</button>
    </form>
</div>

<h2 class="text-xl mb-4">My Orders</h2>
<div class="overflow-x-auto">
    <table class="min-w-full border-collapse">
        <thead class="bg-purple-700 text-white">
            <tr>
                <th class="px-4 py-2 border">Order ID</th>
                <th class="px-4 py-2 border">Name</th>
                <th class="px-4 py-2 border">Phone</th>
                <th class="px-4 py-2 border">Location</th>
                <th class="px-4 py-2 border">Type</th>
                <th class="px-4 py-2 border">Qty</th>
                <th class="px-4 py-2 border">Status</th>
                <th class="px-4 py-2 border">Assigned Staff</th>
                <th class="px-4 py-2 border">Feedback</th>
                <th class="px-4 py-2 border">Admin Reply</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($orders->num_rows == 0): ?>
                <tr><td colspan="10" class="text-center py-4 text-gray-500">No orders placed yet.</td></tr>
            <?php else: ?>
                <?php while ($o = $orders->fetch_assoc()): ?>
                    <tr class="border-b">
                        <td class="px-4 py-2"><?= $o['id'] ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($o['customer_name']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($o['phone']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($o['location']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($o['furniture_type']) ?></td>
                        <td class="px-4 py-2"><?= $o['quantity'] ?></td>
                        <td class="px-4 py-2"><?= $o['status'] ?></td>
                        <td class="px-4 py-2"><?= $o['staff_name'] ?: '-' ?></td>
                        <td class="px-4 py-2 text-sm"><?= nl2br(htmlspecialchars($o['feedback'] ?: '-')) ?></td>
                        <td class="px-4 py-2 text-sm"><?= nl2br(htmlspecialchars($o['admin_reply'] ?: '-')) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'footer.php'; ?>
