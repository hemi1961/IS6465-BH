<?php
require_once 'includes/authorization.php';
requireRole(['Admin']);
require_once 'includes/db.php';
require_once 'includes/validation.php';

$rawId = $_REQUEST['cardId'] ?? $_REQUEST['card_id'] ?? null;
$error = '';
$card = null;

if ($rawId === null || !validateId($rawId)) {
    $error = "Invalid or missing Gift Card ID.";
} else {
    $cardId = (int)$rawId;

    $stmt = $pdo->prepare("SELECT * FROM GIFTCARD WHERE cardId = ?");
    $stmt->execute([$cardId]);
    $card = $stmt->fetch();

    if (!$card) {
        $error = "Gift Card not found.";
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $delStmt = $pdo->prepare("DELETE FROM GIFTCARD WHERE cardId = ?");
            $delStmt->execute([$cardId]);
            header("Location: card-list.php");
            exit;
        } catch (PDOException $e) {
            $error = "Cannot delete this Gift Card because it has existing redemption records.";
        }
    }
}

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<h2>Delete Gift Card</h2>

<?php if ($error && !$card): ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <div class="nav-links">
        <a href="card-list.php" class="button-link">Back to Card List</a>
    </div>
<?php else: ?>
    <?php if ($error): ?>
        <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <p>Are you sure you want to permanently delete this gift card?</p>
    <div class="card-details">
        <img src="images/gift-card.png" alt="<?= htmlspecialchars($card['cardName']) ?>">
        <div>
            <h3><?= htmlspecialchars($card['cardName']) ?></h3>
            <p><strong>Card Type:</strong> <?= htmlspecialchars($card['cardType']) ?></p>
            <p><strong>Card Value:</strong> $<?= htmlspecialchars(number_format($card['cardValue'], 2)) ?></p>
            <p><strong>Points Required:</strong> <?= htmlspecialchars(number_format($card['points'])) ?></p>
        </div>
    </div>
    <form action="card-delete.php" method="POST">
        <input type="hidden" name="cardId" value="<?= htmlspecialchars($card['cardId']) ?>">
        <button type="submit">Confirm Deletion</button>
    </form>
    <div class="nav-links">
        <a href="card-details.php?cardId=<?= urlencode($card['cardId']) ?>" class="button-link button-secondary">Cancel</a>
    </div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
