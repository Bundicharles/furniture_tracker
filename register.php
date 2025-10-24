<?php
session_start();
require 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'customer';
    if ($username === '' || $password === '') {
        $error = 'All fields required.';
    } else {
        $check = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $check->bind_param('s', $username);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $error = 'Username already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $username, $hash, $role);
            if ($stmt->execute()) {
                header('Location: index.php?registered=1');
                exit();
            } else {
                $error = 'Registration failed.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Register - Furniture Tracker</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
<div class="bg-white p-8 rounded shadow-md w-full max-w-md">
<h2 class="text-2xl font-bold mb-4 text-green-700 text-center">Register</h2>
<?php if ($error): ?><p class="text-red-600 text-center mb-3"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" class="space-y-4">
<input type="text" name="username" placeholder="Username" required class="w-full border p-2 rounded" />
<input type="password" name="password" placeholder="Password" required class="w-full border p-2 rounded" />
<select name="role" class="w-full border p-2 rounded">
    <option value="customer">Customer</option>
    <option value="staff">Staff</option>
    <option value="admin">Admin</option>
</select>
<button class="w-full bg-green-700 text-white py-2 rounded hover:bg-green-800">Register</button>
</form>
<p class="mt-4 text-center text-sm">Already have an account? <a href="index.php" class="text-green-700 underline">Login</a></p>
</div>
</body>
</html>