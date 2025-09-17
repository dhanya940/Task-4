<?php
include 'db.php';
session_start();

// --- Redirect if not logged in ---
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// --- Check if post id is given ---
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ Invalid post ID.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("❌ Post not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($post['title']); ?> - Blog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h2><?= htmlspecialchars($post['title']); ?></h2>
    <p><?= nl2br(htmlspecialchars($post['content'])); ?></p>
    <small class="text-muted">Posted on: <?= $post['created_at']; ?></small><br><br>

    <a href="index.php" class="btn btn-secondary">⬅ Back</a>

    <!-- Only Admin & Editor can edit/delete -->
    <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'editor'): ?>
        <a href="edit.php?id=<?= $post['id']; ?>" class="btn btn-warning">✏ Edit</a>
        <a href="delete.php?id=<?= $post['id']; ?>" class="btn btn-danger">🗑 Delete</a>
    <?php endif; ?>

</body>
</html>
