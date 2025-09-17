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

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id']  = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'];

            header("Location: index.php");
            exit();
        } else {
            $message = "❌ Invalid password.";
        }
    } else {
        $message = "❌ User not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow p-4" style="width: 28rem;">
        <h2 class="text-center mb-4">🔑 Login</h2>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success">✅ Registered successfully! Please login.</div>
        <?php endif; ?>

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
            <button type="submit" class="btn btn-success w-50">Login</button>
            <div class="mt-3">
                <a href="register.php">New user? Register</a>
            </div>
        </form>
    </div>
</body>
</html>
