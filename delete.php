<?php
include 'db.php';
session_start();

// --- Check login ---
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// --- Only Admin can delete ---
if ($_SESSION['role'] !== 'admin') {
    die("❌ Access denied. Only Admins can delete posts.");
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("❌ Invalid post ID.");
}

// Delete post
$stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?msg=deleted");
    exit();
} else {
    die("❌ Error deleting post.");
}
