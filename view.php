<?php
include 'db.php';
session_start();

// --- Get user role ---
$userRole = $_SESSION['role'] ?? 'guest';

// --- Validate post id ---
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<div class='alert alert-danger'>Invalid post ID.</div>");
}

$postId = (int)$_GET['id'];

// --- Fetch post ---
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $postId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("<div class='alert alert-danger'>Post not found.</div>");
}

$post = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($post['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <div class="card shadow">
        <div class="card-body">
            <h2 class="card-title"><?= htmlspecialchars($post['title']); ?></h2>
            <p class="card-text"><?= nl2br(htmlspecialchars($post['content'])); ?></p>
            <small class="text-muted">🗓️ Posted on: <?= $post['created_at']; ?></small>
        </div>
    </div>

    <div class="mt-3">
        <a href="index.php" class="btn btn-secondary">⬅️ Back</a>

        <!-- Only Admin & Editor can edit -->
        <?php if ($userRole === 'admin' || $userRole === 'editor'): ?>
            <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-warning">✏️ Edit</a>
        <?php endif; ?>

        <!-- Only Admin can delete -->
        <?php if ($userRole === 'admin'): ?>
            <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-danger"
               onclick="return confirm('Are you sure you want to delete this post?')">🗑️ Delete</a>
        <?php endif; ?>
    </div>

</body>
</html>
