<?php
session_start();
require 'db.php';
$error = '';
$success = '';
if (isset($_GET['registered'])) {
    $success = 'Registration successful — please login.';
}
if (isset($_GET['logout'])) {
    $success = 'You have been logged out.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = 'Please provide username and password.';
    } else {
        $stmt = $conn->prepare('SELECT id, password, role FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $hashed, $role);
            $stmt->fetch();
            if (password_verify($password, $hashed)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;
                if ($role === 'admin') header('Location: admin-dashboard.php');
                elseif ($role === 'staff') header('Location: staff-dashboard.php');
                else header('Location: customer-dashboard.php');
                exit();
            } else {
                $error = 'Incorrect password.';
            }
        } else {
            $error = 'No user found with that username.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Login - Furniture Tracker</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
<div class="bg-white p-8 rounded shadow-md w-full max-w-md">
<h2 class="text-2xl font-bold mb-4 text-green-700 text-center">Login</h2>
<?php if ($success): ?><p class="text-green-600 text-center mb-3"><?= htmlspecialchars($success) ?></p><?php endif; ?>
<?php if ($error): ?><p class="text-red-600 text-center mb-3"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post" class="space-y-4">
<input type="text" name="username" placeholder="Username" required class="w-full border p-2 rounded" />
<input type="password" name="password" placeholder="Password" required class="w-full border p-2 rounded" />
<button class="w-full bg-green-700 text-white py-2 rounded hover:bg-green-800">Login</button>
</form>
<p class="mt-4 text-center text-sm">Don't have an account? <a href="register.php" class="text-green-700 underline">Register</a></p>
</div>
</body>
</html>