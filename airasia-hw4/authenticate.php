<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$userName = trim($_POST['userName'] ?? '');
$password = $_POST['password'] ?? '';

if ($userName === '' || $password === '') {
    header("Location: login.php?error=1");
    exit;
}

$stmt = $pdo->prepare("SELECT userId, userName, password, role FROM USER WHERE userName = ?");
$stmt->execute([$userName]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    session_start();
    session_regenerate_id(true);
    $_SESSION['userId'] = (int)$user['userId'];
    $_SESSION['userName'] = $user['userName'];
    $_SESSION['role'] = $user['role'];

    header("Location: card-list.php");
    exit;
}

header("Location: login.php?error=1");
exit;
