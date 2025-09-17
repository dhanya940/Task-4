<?php
include 'db.php';
session_start();

// --- Check login ---
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// --- Only Admin & Editor can edit ---
if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'editor') {
    die("❌ Access denied. You are not allowed to edit posts.");
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("❌ Invalid post ID.");
}

// Fetch post
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("❌ Post not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title && $content) {
        $update = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
        $update->bind_param("ssi", $title, $content, $id);
        if ($update->execute()) {
            header("Location: index.php?msg=updated");
            exit();
        } else {
            $error = "❌ Error updating post.";
        }
    } else {
        $error = "❌ Title and content cannot be empty.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>✏️ Edit Post</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($post['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="5" required><?= htmlspecialchars($post['content']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
