<?php
include 'db.php';
session_start();

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if (strlen($username) < 3) {
        $message = "❌ Username must be at least 3 characters.";
    } elseif (strlen($password) < 5) {
        $message = "❌ Password must be at least 5 characters.";
    } elseif (!in_array($role, ['admin', 'editor', 'user'])) {
        $message = "❌ Invalid role.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "❌ Username already taken.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $username, $hash, $role);
            if ($insert->execute()) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $message = "❌ Error creating account.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow p-4" style="width: 28rem;">
        <h2 class="text-center mb-4">📝 Register</h2>

        <?php if ($message): ?>
            <div class="alert alert-danger"><?= $message; ?></div>
        <?php endif; ?>

        <form method="POST" class="text-center">
            <div class="mb-3">
                <input type="text" name="username" class="form-control w-75 mx-auto" placeholder="Enter username" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control w-75 mx-auto" placeholder="Enter password" required>
            </div>
            <div class="mb-3">
                <select name="role" class="form-select w-75 mx-auto" required>
                    <option value="user">User</option>
                    <option value="editor">Editor</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-50">Register</button>
            <div class="mt-3">
                <a href="login.php">Already have an account? Login</a>
            </div>
        </form>
    </div>
</body>
</html>
