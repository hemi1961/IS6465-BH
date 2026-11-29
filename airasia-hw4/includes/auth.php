<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['userId']) || empty($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}
?>
