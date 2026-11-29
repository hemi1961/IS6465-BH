<?php
require_once 'includes/authorization.php';
requireRole(['Customer']);
require_once 'includes/db.php';
require_once 'includes/validation.php';

$acctStmt = $pdo->prepare("SELECT accountId, points FROM ACCOUNT WHERE userId = ?");
$acctStmt->execute([$_SESSION['userId']]);
$account = $acctStmt->fetch();

if (!$account) {
    die("Customer account not found.");
}

$selectedCard = null;
$error = '';
$rawId = $_GET['cardId'] ?? $_GET['card_id'] ?? null;

if ($rawId !== null) {
    if (!validateId($rawId)) {
        $error = "Invalid Gift Card ID.";
    } else {
        $cardStmt = $pdo->prepare("SELECT * FROM GIFTCARD WHERE cardId = ?");
        $cardStmt->execute([(int)$rawId]);
        $selectedCard = $cardStmt->fetch();
        if (!$selectedCard) {
            $error = "Selected Gift Card does not exist.";
        }
    }
}

$cards = $pdo->query("SELECT * FROM GIFTCARD ORDER BY points ASC")->fetchAll();

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<h2>Redeem a Gift Card</h2>
<p><strong>Your Available Points:</strong> <?= htmlspecialchars(number_format($account['points'])) ?></p>

<?php if ($error): ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if ($selectedCard): ?>
    <div class="card-details">
        <img src="images/gift-card.png" alt="<?= htmlspecialchars($selectedCard['cardName']) ?>">
        <div>
            <h3>Confirm Redemption: <?= htmlspecialchars($selectedCard['cardName']) ?></h3>
            <p><strong>Card Type:</strong> <?= htmlspecialchars($selectedCard['cardType']) ?></p>
            <p><strong>Card Value:</strong> $<?= htmlspecialchars(number_format($selectedCard['cardValue'], 2)) ?></p>
            <p><strong>Points Required:</strong> <?= htmlspecialchars(number_format($selectedCard['points'])) ?></p>
        </div>
    </div>
    <form action="process-redemption.php" method="POST">
        <input type="hidden" name="cardId" value="<?= htmlspecialchars($selectedCard['cardId']) ?>">
        <button type="submit">Confirm Redemption</button>
    </form>
    <div class="nav-links">
        <a href="redeem.php" class="button-link button-secondary">Choose a Different Card</a>
    </div>
<?php else: ?>
    <?php foreach ($cards as $card): ?>
        <div class="card-item">
            <img src="images/gift-card.png" alt="<?= htmlspecialchars($card['cardName']) ?>">
            <div>
                <h3><?= htmlspecialchars($card['cardName']) ?></h3>
                <p>Value: $<?= htmlspecialchars(number_format($card['cardValue'], 2)) ?> | Points Required: <?= htmlspecialchars(number_format($card['points'])) ?></p>
                <a href="redeem.php?cardId=<?= urlencode($card['cardId']) ?>" class="button-link">Select to Redeem</a>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
