<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    if (!empty($title) && !empty($content)) {
        $stmt = $conn->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $content, $user_id);
        $stmt->execute();
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0ebe1;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }
        .form-container {
            max-width: 600px;
            margin: 80px auto;
        }

        /* Dark Mode */
        body.dark-mode {
            background-color: #121212 !important;
            color: #e0e0e0 !important;
        }
        .card.dark-mode {
            background-color: #1e1e1e;
            color: #e0e0e0;
        }
        .form-control.dark-mode {
            background-color: #2a2a2a;
            color: #fff;
            border-color: #444;
        }
        .btn-outline-secondary.dark-mode {
            color: #e0e0e0;
            border-color: #e0e0e0;
        }
    </style>
</head>
<body>

<div class="container form-container">
    <!-- Theme Toggle -->
    <div class="text-end mb-3">
        <button id="themeToggle" class="btn btn-sm btn-outline-secondary">☀️ Light</button>
    </div>

    <div class="card" id="formCard">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Create New Post</h4>
        </div>
        <div class="card-body">
            <form method="post" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label class="form-label">Post Title</label>
                    <input type="text" name="title" class="form-control" required>
                    <div class="invalid-feedback">Title is required.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Post Content</label>
                    <textarea name="content" class="form-control" rows="6" required></textarea>
                    <div class="invalid-feedback">Content is required.</div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success">Publish</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap & Theme Toggle Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleBtn = document.getElementById("themeToggle");
const body = document.body;
const formCard = document.getElementById("formCard");
const formControls = document.querySelectorAll(".form-control");

function applyTheme(isDark) {
    if (isDark) {
        body.classList.add("dark-mode");
        formCard.classList.add("dark-mode");
        toggleBtn.innerText = "🌙 Dark";
        formControls.forEach(ctrl => ctrl.classList.add("dark-mode"));
    } else {
        body.classList.remove("dark-mode");
        formCard.classList.remove("dark-mode");
        toggleBtn.innerText = "☀️ Light";
        formControls.forEach(ctrl => ctrl.classList.remove("dark-mode"));
    }
}

// Initial theme
const savedTheme = localStorage.getItem("theme");
applyTheme(savedTheme === "dark");

// Toggle on click
toggleBtn.addEventListener("click", () => {
    const isDark = !body.classList.contains("dark-mode");
    applyTheme(isDark);
    localStorage.setItem("theme", isDark ? "dark" : "light");
});

// Form validation
(() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', e => {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>

</body>
</html>
