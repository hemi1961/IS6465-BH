<?php
require_once __DIR__ . '/auth.php';

function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function requireRole(array $allowedRoles) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowedRoles, true)) {
        http_response_code(403);
        require_once __DIR__ . '/header.php';
        require_once __DIR__ . '/nav.php';
        echo '<h2>Access Denied</h2>';
        echo '<p class="error-msg">You do not have permission to access this page.</p>';
        echo '<div class="nav-links"><a href="card-list.php" class="button-link">Return to Gift Card List</a></div>';
        require_once __DIR__ . '/footer.php';
        exit;
    }
}
?>
