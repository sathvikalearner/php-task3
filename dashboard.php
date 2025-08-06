<?php
session_start();
include 'config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;
$search_term = "%$search%";

// Get total post count
$count_query = "SELECT COUNT(*) FROM posts WHERE title LIKE ? OR content LIKE ?";
$stmt = $conn->prepare($count_query);
$stmt->bind_param("ss", $search_term, $search_term);
$stmt->execute();
$stmt->bind_result($total_posts);
$stmt->fetch();
$stmt->close();

$total_pages = max(1, ceil($total_posts / $limit));

// Get posts with user info
$query = "SELECT posts.*, users.username FROM posts 
          JOIN users ON posts.user_id = users.id 
          WHERE posts.title LIKE ? OR posts.content LIKE ? 
          ORDER BY posts.created_at DESC 
          LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssii", $search_term, $search_term, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0ebe1;
            font-family: 'Segoe UI', sans-serif;
        }
        body.dark-mode {
            background-color: #121212 !important;
            color: #e0e0e0 !important;
        }
        .card {
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .card.dark-mode {
            background-color: #1e1e1e;
            color: #e0e0e0;
        }
        .table.dark-mode, .table.dark-mode th, .table.dark-mode td {
            background-color: #1e1e1e;
            color: #e0e0e0;
        }
        .btn-outline-secondary.dark-mode {
            color: #e0e0e0;
            border-color: #e0e0e0;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <!-- Header and Theme Toggle -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard</h2>
        <div class="d-flex align-items-center gap-2">
            <button id="themeToggle" class="btn btn-sm btn-outline-secondary">☀️ Light</button>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Post deleted successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search Form -->
    <form method="get" class="input-group mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search posts..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <a href="create.php" class="btn btn-success mb-3">Create New Post</a>

    <!-- Posts Table -->
    <div class="card" id="cardWrapper">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0" id="postTable">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Created</th>
                        <th style="width: 230px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td>
                                <a href="view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">View</a>
                                <?php if ($_SESSION['user_id'] == $row['user_id']): ?>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')">Delete</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">No posts found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Theme Toggle Script -->
<script>
const toggleBtn = document.getElementById("themeToggle");
const body = document.body;
const card = document.getElementById("cardWrapper");
const table = document.getElementById("postTable");

function applyTheme(isDark) {
    if (isDark) {
        body.classList.add("dark-mode");
        card.classList.add("dark-mode");
        table.classList.add("dark-mode");
        toggleBtn.innerText = "🌙 Dark";
    } else {
        body.classList.remove("dark-mode");
        card.classList.remove("dark-mode");
        table.classList.remove("dark-mode");
        toggleBtn.innerText = "☀️ Light";
    }
}

// Load saved theme
const savedTheme = localStorage.getItem("theme");
applyTheme(savedTheme === "dark");

// Toggle theme on click
toggleBtn.addEventListener("click", () => {
    const isDark = !body.classList.contains("dark-mode");
    applyTheme(isDark);
    localStorage.setItem("theme", isDark ? "dark" : "light");
});
</script>

</body>
</html>
