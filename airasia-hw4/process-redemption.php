<?php
require_once 'includes/authorization.php';
requireRole(['Customer']);
require_once 'includes/db.php';
require_once 'includes/validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: redeem.php");
    exit;
}

$cardId = $_POST['cardId'] ?? $_POST['card_id'] ?? '';
$error = '';
$confirmation = null;

if (!validateId($cardId)) {
    $error = "Invalid Gift Card selection.";
} else {
    try {
        $pdo->beginTransaction();

        $cardStmt = $pdo->prepare("SELECT * FROM GIFTCARD WHERE cardId = ?");
        $cardStmt->execute([(int)$cardId]);
        $card = $cardStmt->fetch();

        if (!$card) {
            $pdo->rollBack();
            $error = "Selected Gift Card was not found.";
        } else {
            $acctStmt = $pdo->prepare("SELECT accountId, points FROM ACCOUNT WHERE userId = ?");
            $acctStmt->execute([$_SESSION['userId']]);
            $account = $acctStmt->fetch();

            if (!$account) {
                $pdo->rollBack();
                $error = "Customer account record not found.";
            } elseif ((int)$account['points'] < (int)$card['points']) {
                $pdo->rollBack();
                $error = "Insufficient points. You have " . number_format($account['points']) .
                         " points, but this gift card requires " . number_format($card['points']) . " points.";
            } else {
                $redemptionDate = date('Y-m-d H:i:s');

                $insertStmt = $pdo->prepare("
                    INSERT INTO REDEMPTION (date, accountId, cardId, pointsRedeemed)
                    VALUES (?, ?, ?, ?)
                ");
                $insertStmt->execute([
                    $redemptionDate,
                    $account['accountId'],
                    $card['cardId'],
                    $card['points']
                ]);

                $updateStmt = $pdo->prepare("
                    UPDATE ACCOUNT
                    SET points = points - ?
                    WHERE accountId = ? AND points >= ?
                ");
                $updateStmt->execute([
                    $card['points'],
                    $account['accountId'],
                    $card['points']
                ]);

                if ($updateStmt->rowCount() !== 1) {
                    throw new RuntimeException("Point deduction failed.");
                }

                $pdo->commit();

                $confirmation = [
                    'cardName'        => $card['cardName'],
                    'cardValue'       => $card['cardValue'],
                    'pointsRedeemed'  => $card['points'],
                    'remainingPoints' => (int)$account['points'] - (int)$card['points'],
                    'date'            => $redemptionDate,
                ];
            }
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = "Redemption could not be completed. No points were deducted.";
    }
}

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<h2>Redemption Result</h2>

<?php if ($error): ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    <div class="nav-links">
        <a href="redeem.php" class="button-link">Back to Redeem</a>
        <a href="customer-profile.php" class="button-link button-secondary">View My Profile</a>
    </div>
<?php elseif ($confirmation): ?>
    <div class="success-msg">
        <h3>Redemption Confirmed!</h3>
        <p><strong>Gift Card:</strong> <?= htmlspecialchars($confirmation['cardName']) ?></p>
        <p><strong>Card Value:</strong> $<?= htmlspecialchars(number_format($confirmation['cardValue'], 2)) ?></p>
        <p><strong>Points Redeemed:</strong> <?= htmlspecialchars(number_format($confirmation['pointsRedeemed'])) ?></p>
        <p><strong>Updated Point Balance:</strong> <?= htmlspecialchars(number_format($confirmation['remainingPoints'])) ?></p>
        <p><strong>Date:</strong> <?= htmlspecialchars($confirmation['date']) ?></p>
    </div>
    <div class="nav-links">
        <a href="customer-profile.php" class="button-link">View My Profile</a>
        <a href="redeem.php" class="button-link button-secondary">Redeem Another Card</a>
    </div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
