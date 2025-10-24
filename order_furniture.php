<?php
session_start();
require_once 'db.php';

// Only allow logged-in customers
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['furniture_id'])) {
    $customer_id = $_SESSION['user_id'];
    $furniture_id = intval($_POST['furniture_id']);

    // Get the selected furniture item
    $stmt = $conn->prepare("SELECT item_name, price, status FROM furniture WHERE id = ?");
    $stmt->bind_param("i", $furniture_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();

    if ($item && $item['status'] === 'Available') {
        // Insert into orders table
        $stmt2 = $conn->prepare("INSERT INTO orders (customer_id, furniture_type, quantity, details) VALUES (?, ?, 1, ?)");
        $details = "Ordered: " . $item['item_name'] . " (Price: KSh " . number_format($item['price'], 2) . "). Payment after delivery.";
        $stmt2->bind_param("iss", $customer_id, $item['item_name'], $details);
        $stmt2->execute();

        $_SESSION['success_message'] = "✅ Order placed successfully for {$item['item_name']} (KSh " . number_format($item['price'], 2) . ")";
    } else {
        $_SESSION['error_message'] = "❌ Item not available or no longer exists.";
    }
}

// Redirect back to dashboard
header("Location: customer-dashboard.php");
exit();
