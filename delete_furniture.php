<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','staff'])) {
    header('Location: index.php');
    exit();
}
$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conn->prepare('SELECT image FROM furniture WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($img);
    $stmt->fetch();
    $stmt->close();
    if ($img) {
        @unlink(__DIR__ . '/uploads/' . $img);
    }
    $del = $conn->prepare('DELETE FROM furniture WHERE id = ?');
    $del->bind_param('i', $id);
    $del->execute();
}
header('Location: manage_furniture.php');
exit();
?>