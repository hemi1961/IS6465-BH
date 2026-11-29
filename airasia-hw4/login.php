<?php
if (isset($_COOKIE[session_name()])) {
    session_start();
    if (!empty($_SESSION['userId'])) {
        header("Location: card-list.php");
        exit;
    }
}
$error = isset($_GET['error']) ? "Invalid username or password." : "";
require_once 'includes/header.php';
?>
<h1>AirAsia Rewards Login</h1>
<?php if ($error): ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form action="authenticate.php" method="POST">
    <label for="userName">Username:</label>
    <input type="text" id="userName" name="userName" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Login</button>
</form>
<?php require_once 'includes/footer.php'; ?>
