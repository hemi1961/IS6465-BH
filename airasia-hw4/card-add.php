<?php
require_once 'includes/authorization.php';
requireRole(['Admin']);
require_once 'includes/db.php';
require_once 'includes/validation.php';

$error = '';
$name = '';
$type = 'Travel';
$value = '';
$points = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['cardName'] ?? '');
    $type = $_POST['cardType'] ?? '';
    $value = $_POST['cardValue'] ?? '';
    $points = $_POST['points'] ?? '';

    if (!validateCardName($name) || !validateCardType($type) || !validateCardValue($value) || !validatePoints($points)) {
        $error = "Validation failed. Please provide a valid Card Name, Card Type, positive Card Value, and positive whole number for Points Required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $type, (float)$value, (int)$points]);
        header("Location: card-list.php");
        exit;
    }
}

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<h2>Add New Gift Card</h2>
<?php if ($error): ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form action="card-add.php" method="POST">
    <label for="cardName">Card Name:</label>
    <input type="text" id="cardName" name="cardName" value="<?= htmlspecialchars($name) ?>" required>

    <label for="cardType">Card Type:</label>
    <select id="cardType" name="cardType" required>
        <option value="Travel" <?= $type === 'Travel' ? 'selected' : '' ?>>Travel</option>
        <option value="Dining" <?= $type === 'Dining' ? 'selected' : '' ?>>Dining</option>
        <option value="Retail" <?= $type === 'Retail' ? 'selected' : '' ?>>Retail</option>
    </select>

    <label for="cardValue">Card Value ($):</label>
    <input type="number" id="cardValue" name="cardValue" step="0.01" min="0.01" value="<?= htmlspecialchars($value) ?>" required>

    <label for="points">Points Required:</label>
    <input type="number" id="points" name="points" min="1" value="<?= htmlspecialchars($points) ?>" required>

    <button type="submit">Add Gift Card</button>
</form>
<div class="nav-links">
    <a href="card-list.php" class="button-link button-secondary">Cancel</a>
</div>
<?php require_once 'includes/footer.php'; ?>
