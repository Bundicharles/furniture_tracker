<?php
include 'header.php';
require_once 'db.php';

// Fetch furniture items
$query = "SELECT id, item_name, category, status, image, price FROM furniture";
$result = $conn->query($query);
?>

<h2 class="text-2xl font-bold mb-4">Available Furniture</h2>

<?php if ($result && $result->num_rows > 0): ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="bg-white p-4 rounded-lg shadow-md">
            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" 
                 alt="<?= htmlspecialchars($row['item_name']) ?>" 
                 class="w-full h-48 object-cover rounded mb-3">

            <h3 class="text-xl font-semibold mb-2"><?= htmlspecialchars($row['item_name']) ?></h3>
            <p class="text-gray-700 mb-1">Category: <?= htmlspecialchars($row['category']) ?></p>
            <p class="text-gray-600 mb-1">Status: 
                <span class="<?= $row['status'] === 'Available' ? 'text-green-600' : 'text-red-600' ?>">
                    <?= htmlspecialchars($row['status']) ?>
                </span>
            </p>
            <p class="text-green-700 font-bold mb-3">KSh <?= number_format($row['price'], 2) ?></p>

            <?php if ($row['status'] === 'Available'): ?>
                <form action="order_furniture.php" method="post">
                    <input type="hidden" name="furniture_id" value="<?= $row['id'] ?>">
                    <button type="submit" 
                            class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded transition duration-200">
                        Order Now
                    </button>
                </form>
            <?php else: ?>
                <button disabled class="bg-gray-400 text-white px-4 py-2 rounded">Out of Stock</button>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>
<?php else: ?>
    <p class="text-gray-600 italic">No furniture items found.</p>
<?php endif; ?>

<?php include 'footer.php'; ?>
