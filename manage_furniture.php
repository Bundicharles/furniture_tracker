<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','staff'])) {
    header('Location: index.php');
    exit();
}
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_item'])) {
        $name = trim($_POST['item_name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price = floatval($_POST['price'] ?? 0); // added price
        $status = $_POST['status'] ?? 'Available';
        $image = '';

        if (!empty($_FILES['image']['name'])) {
            $targetDir = 'uploads/';
            if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
            $fname = time() . '_' . basename($_FILES['image']['name']);
            $targetFile = $targetDir . $fname;
            $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif'])) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $image = $fname;
                } else {
                    $error = 'Upload error.';
                }
            } else {
                $error = 'Invalid image type.';
            }
        }

        if (!$error) {
            $stmt = $conn->prepare('INSERT INTO furniture (item_name, category, price, status, image) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('ssdss', $name, $category, $price, $status, $image);
            if ($stmt->execute()) $success = 'Added.';
            else $error = 'DB error: ' . $conn->error;
        }
    }

    if (isset($_POST['edit_item'])) {
        $id = intval($_POST['id']);
        $name = trim($_POST['item_name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $status = $_POST['status'] ?? 'Available';
        if (!empty($_FILES['image']['name'])) {
            $targetDir = 'uploads/';
            if (!file_exists($targetDir)) mkdir($targetDir, 0755, true);
            $fname = time() . '_' . basename($_FILES['image']['name']);
            $targetFile = $targetDir . $fname;
            $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif'])) {
                move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
                $stmt = $conn->prepare('UPDATE furniture SET item_name=?, category=?, price=?, status=?, image=? WHERE id=?');
                $stmt->bind_param('ssdssi', $name, $category, $price, $status, $fname, $id);
                $stmt->execute();
            }
        } else {
            $stmt = $conn->prepare('UPDATE furniture SET item_name=?, category=?, price=?, status=? WHERE id=?');
            $stmt->bind_param('ssdsi', $name, $category, $price, $status, $id);
            $stmt->execute();
        }
        header('Location: manage_furniture.php');
        exit();
    }
}
$furniture = $conn->query('SELECT * FROM furniture ORDER BY created_at DESC');
?>
<?php $page_title = 'Manage Furniture'; $nav_color = 'green-700'; require 'header.php'; ?>
<div class="flex justify-between items-center mb-4">
  <h2 class="text-xl font-semibold text-green-700">Furniture Inventory</h2>
  <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-green-600 text-white px-4 py-2 rounded">+ Add Furniture</button>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full border-collapse">
<thead class="bg-green-700 text-white">
<tr><th class="p-2">Image</th><th class="p-2">Name</th><th class="p-2">Category</th><th class="p-2">Price (Ksh)</th><th class="p-2">Status</th><th class="p-2">Actions</th></tr>
</thead>
<tbody>
<?php if ($furniture && $furniture->num_rows > 0): ?>
<?php while ($row = $furniture->fetch_assoc()): ?>
<tr class="border-t">
<td class="p-2 text-center"><?php if ($row['image']): ?><img src="uploads/<?= htmlspecialchars($row['image']) ?>" width="70" class="mx-auto rounded"><?php else: ?>No image<?php endif; ?></td>
<td class="p-2"><?= htmlspecialchars($row['item_name']) ?></td>
<td class="p-2"><?= htmlspecialchars($row['category']) ?></td>
<td class="p-2 text-green-700 font-semibold"><?= number_format($row['price'], 2) ?></td>
<td class="p-2"><?= htmlspecialchars($row['status']) ?></td>
<td class="p-2 text-center">
<button onclick="openEditModal(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['item_name'])) ?>', '<?= htmlspecialchars(addslashes($row['category'])) ?>', <?= $row['price'] ?>, '<?= htmlspecialchars($row['status']) ?>')" class="bg-blue-600 text-white px-3 py-1 rounded">Edit</button>
<a href="delete_furniture.php?id=<?= $row['id'] ?>" class="bg-red-600 text-white px-3 py-1 rounded" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="6" class="p-4 text-center text-gray-500">No items found</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
<form method="post" enctype="multipart/form-data" class="bg-white p-6 rounded w-96">
<h3 class="text-lg font-semibold text-green-700 mb-3">Add Furniture</h3>
<input type="text" name="item_name" placeholder="Name" required class="w-full p-2 mb-2 border rounded">
<input type="text" name="category" placeholder="Category" class="w-full p-2 mb-2 border rounded">
<input type="number" name="price" placeholder="Price (Ksh)" required class="w-full p-2 mb-2 border rounded">
<select name="status" class="w-full p-2 mb-2 border rounded"><option>Available</option><option>Out of Stock</option><option>Reserved</option></select>
<input type="file" name="image" class="w-full mb-3">
<div class="flex justify-end gap-2"><button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="bg-gray-400 text-white px-3 py-1 rounded">Cancel</button><button type="submit" name="add_item" class="bg-green-600 text-white px-3 py-1 rounded">Save</button></div>
</form>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
<form method="post" enctype="multipart/form-data" class="bg-white p-6 rounded w-96">
<h3 class="text-lg font-semibold text-blue-700 mb-3">Edit Furniture</h3>
<input type="hidden" name="id" id="edit_id">
<input type="text" name="item_name" id="edit_name" required class="w-full p-2 mb-2 border rounded">
<input type="text" name="category" id="edit_category" class="w-full p-2 mb-2 border rounded">
<input type="number" name="price" id="edit_price" required class="w-full p-2 mb-2 border rounded">
<select name="status" id="edit_status" class="w-full p-2 mb-2 border rounded"><option>Available</option><option>Out of Stock</option><option>Reserved</option></select>
<input type="file" name="image" class="w-full mb-3">
<div class="flex justify-end gap-2"><button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="bg-gray-400 text-white px-3 py-1 rounded">Cancel</button><button type="submit" name="edit_item" class="bg-blue-600 text-white px-3 py-1 rounded">Update</button></div>
</form>
</div>

<script>
function openEditModal(id, name, category, price, status) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_category').value = category;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_status').value = status;
    document.getElementById('editModal').classList.remove('hidden');
}
</script>
<?php require 'footer.php'; ?>
