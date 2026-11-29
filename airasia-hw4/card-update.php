<?php
require_once 'includes/authorization.php';
requireRole(['Admin']);
require_once 'includes/db.php';
require_once 'includes/validation.php';

$rawId = $_REQUEST['cardId'] ?? $_REQUEST['card_id'] ?? null;
$error = '';
$fatalError = '';
$card = null;

if ($rawId === null || !validateId($rawId)) {
    $fatalError = "Invalid or missing Gift Card ID.";
} else {
    $cardId = (int)$rawId;

    $stmt = $pdo->prepare("SELECT * FROM GIFTCARD WHERE cardId = ?");
    $stmt->execute([$cardId]);
    $card = $stmt->fetch();

    if (!$card) {
        $fatalError = "Gift Card not found.";
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['cardName'] ?? '');
        $type = $_POST['cardType'] ?? '';
        $value = $_POST['cardValue'] ?? '';
        $points = $_POST['points'] ?? '';

        if (!validateCardName($name) || !validateCardType($type) || !validateCardValue($value) || !validatePoints($points)) {
            $error = "Validation failed. Please provide a valid Card Name, Card Type, positive Card Value, and positive whole number for Points Required.";
            $card['cardName'] = $name;
            $card['cardType'] = $type;
            $card['cardValue'] = $value;
            $card['points'] = $points;
        } else {
            $updateStmt = $pdo->prepare("UPDATE GIFTCARD SET cardName = ?, cardType = ?, cardValue = ?, points = ? WHERE cardId = ?");
            $updateStmt->execute([$name, $type, (float)$value, (int)$points, $cardId]);
            header("Location: card-details.php?cardId=" . urlencode($cardId) . "&updated=1");
            exit;
        }
    }
}

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<h2>Update Gift Card</h2>

<?php if ($fatalError): ?>
    <p class="error-msg"><?= htmlspecialchars($fatalError) ?></p>
    <div class="nav-links">
        <a href="card-list.php" class="button-link">Back to Card List</a>
    </div>
<?php else: ?>
    <?php if ($error): ?>
        <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="card-update.php" method="POST">
        <input type="hidden" name="cardId" value="<?= htmlspecialchars($card['cardId']) ?>">

        <label for="cardName">Card Name:</label>
        <input type="text" id="cardName" name="cardName" value="<?= htmlspecialchars($card['cardName']) ?>" required>

        <label for="cardType">Card Type:</label>
        <select id="cardType" name="cardType" required>
            <option value="Travel" <?= $card['cardType'] === 'Travel' ? 'selected' : '' ?>>Travel</option>
            <option value="Dining" <?= $card['cardType'] === 'Dining' ? 'selected' : '' ?>>Dining</option>
            <option value="Retail" <?= $card['cardType'] === 'Retail' ? 'selected' : '' ?>>Retail</option>
        </select>

        <label for="cardValue">Card Value ($):</label>
        <input type="number" id="cardValue" name="cardValue" step="0.01" min="0.01" value="<?= htmlspecialchars($card['cardValue']) ?>" required>

        <label for="points">Points Required:</label>
        <input type="number" id="points" name="points" min="1" value="<?= htmlspecialchars($card['points']) ?>" required>

        <button type="submit">Update Gift Card</button>
    </form>
    <div class="nav-links">
        <a href="card-details.php?cardId=<?= urlencode($card['cardId']) ?>" class="button-link button-secondary">Cancel</a>
    </div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
