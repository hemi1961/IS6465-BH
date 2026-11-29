<?php
require_once 'includes/authorization.php';
requireRole(['Admin', 'Customer']);
require_once 'includes/db.php';
require_once 'includes/validation.php';

$rawId = $_GET['cardId'] ?? $_GET['card_id'] ?? null;
$card = null;
$error = '';

if ($rawId === null || !validateId($rawId)) {
    $error = "Invalid or missing Gift Card ID.";
} else {
    $stmt = $pdo->prepare("SELECT * FROM GIFTCARD WHERE cardId = ?");
    $stmt->execute([(int)$rawId]);
    $card = $stmt->fetch();
    if (!$card) {
        $error = "Gift Card not found.";
    }
}

$updated = isset($_GET['updated']);

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<h2>Gift Card Details</h2>

<?php if ($error): ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <div class="nav-links">
        <a href="card-list.php" class="button-link">Back to Card List</a>
    </div>
<?php else: ?>
    <?php if ($updated): ?>
        <p class="success-msg">Gift Card updated successfully.</p>
    <?php endif; ?>
    <div class="card-details">
        <img src="images/gift-card.png" alt="<?= htmlspecialchars($card['cardName']) ?>">
        <div>
            <h3><?= htmlspecialchars($card['cardName']) ?></h3>
            <p><strong>Card Type:</strong> <?= htmlspecialchars($card['cardType']) ?></p>
            <p><strong>Card Value:</strong> $<?= htmlspecialchars(number_format($card['cardValue'], 2)) ?></p>
            <p><strong>Points Required:</strong> <?= htmlspecialchars(number_format($card['points'])) ?></p>
        </div>
    </div>
    <div class="nav-links">
        <?php if (hasRole('Admin')): ?>
            <a href="card-update.php?cardId=<?= urlencode($card['cardId']) ?>" class="button-link">Update Gift Card</a>
            <a href="card-delete.php?cardId=<?= urlencode($card['cardId']) ?>" class="button-link button-secondary">Delete Gift Card</a>
        <?php elseif (hasRole('Customer')): ?>
            <a href="redeem.php?cardId=<?= urlencode($card['cardId']) ?>" class="button-link">Redeem This Card</a>
        <?php endif; ?>
        <a href="card-list.php" class="button-link button-secondary">Back to Card List</a>
    </div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
