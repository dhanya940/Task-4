<?php
include 'db.php';
session_start();

// --- Redirect if not logged in ---
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// --- Get logged in user role ---
$userRole = $_SESSION['role'] ?? 'user';

// --- Search functionality ---
$search = isset($_GET['q']) ? $_GET['q'] : "";

// --- Pagination setup ---
$perPage = 3;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $perPage;

// Count total posts
$countSql = "SELECT COUNT(*) AS total FROM posts 
             WHERE title LIKE ? OR content LIKE ?";
$stmt = $conn->prepare($countSql);
$like = "%$search%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$countResult = $stmt->get_result()->fetch_assoc();
$totalPosts = $countResult['total'];
$totalPages = ceil($totalPosts / $perPage);

// Fetch posts
$sql = "SELECT * FROM posts 
        WHERE title LIKE ? OR content LIKE ?
        ORDER BY created_at DESC 
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $like, $like, $offset, $perPage);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body.dark-mode {
            background-color: #121212;
            color: white;
        }
        body.dark-mode .card {
            background-color: #1e1e1e;
            color: white;
        }
        .theme-toggle {
            cursor: pointer;
        }
    </style>
</head>
<body class="container mt-4">

    <!-- Top Navbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📚 Blog Posts</h2>
        <div>
            <button class="btn btn-secondary theme-toggle">🌙 / ☀️</button>
            <a href="logout.php" class="btn btn-danger ms-2">🚪 Logout</a>
        </div>
    </div>

    <!-- Search Form -->
    <form method="get" class="d-flex mb-3">
        <input type="text" name="q" class="form-control me-2" placeholder="Search posts..."
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title"><?= htmlspecialchars($row['title']) ?></h4>
                    <p class="card-text"><?= nl2br(htmlspecialchars($row['content'])) ?></p>
                    <small class="text-muted">Posted on: <?= $row['created_at'] ?></small><br>

                    <!-- View always available -->
                    <a href="view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info mt-2">View</a>

                    <!-- Edit allowed for Admin + Editor -->
                    <?php if ($userRole === 'admin' || $userRole === 'editor'): ?>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning mt-2">Edit</a>
                    <?php endif; ?>

                    <!-- Delete allowed only for Admin -->
                    <?php if ($userRole === 'admin'): ?>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger mt-2">Delete</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>

        <!-- Pagination -->
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&q=<?= urlencode($search) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>

    <?php else: ?>
        <div class="alert alert-info">No posts found.</div>
    <?php endif; ?>

    <!-- Only Admin/Editor can add posts -->
    <?php if ($userRole === 'admin' || $userRole === 'editor'): ?>
        <a href="create.php" class="btn btn-success">➕ Add New Post</a>
    <?php endif; ?>

    <script>
        const toggleBtn = document.querySelector(".theme-toggle");
        toggleBtn.addEventListener("click", () => {
            document.body.classList.toggle("dark-mode");
        });
    </script>
</body>
</html>
