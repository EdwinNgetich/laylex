<?php
// config/auth.php
// Include this at the top of ANY admin page to require login
// Usage: require_once '../config/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../admin/login.php");
    exit();
}

// Helper: restrict a page to superuser only
// Usage: superuser_only();
function superuser_only() {
    if ($_SESSION['role'] !== 'superuser') {
        http_response_code(403);
        die('
        <!DOCTYPE html><html><head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        </head><body class="bg-dark text-white d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="text-center">
            <h1 style="font-size:4rem;">403</h1>
            <p class="text-muted">You do not have permission to access this page.</p>
            <a href="dashboard.php" class="btn btn-outline-warning btn-sm mt-2">Back to Dashboard</a>
        </div>
        </body></html>
        ');
    }
}

// Helper: check if current user is superuser (for showing/hiding UI elements)
// Usage: if (is_superuser()) { ... }
function is_superuser() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'superuser';
}