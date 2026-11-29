<?php
require_once 'includes/authorization.php';
requireRole(['Customer']);
require_once 'includes/db.php';

$stmt = $pdo->prepare("
    SELECT u.userName, u.firstName, u.lastName, u.role,
           a.accountId, a.accountType, a.points
    FROM USER u
    INNER JOIN ACCOUNT a ON u.userId = a.userId
    WHERE u.userId = ?
");
$stmt->execute([$_SESSION['userId']]);
$profile = $stmt->fetch();

if (!$profile) {
    die("Customer account not found.");
}

$histStmt = $pdo->prepare("
    SELECT r.date, g.cardName, g.cardValue, r.pointsRedeemed
    FROM REDEMPTION r
    INNER JOIN GIFTCARD g ON r.cardId = g.cardId
    WHERE r.accountId = ?
    ORDER BY r.redeemId DESC
");
$histStmt->execute([$profile['accountId']]);
$redemptions = $histStmt->fetchAll();

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<h2>My Customer Profile</h2>
<div class="card-details">
    <div>
        <p><strong>Name:</strong> <?= htmlspecialchars($profile['firstName'] . ' ' . $profile['lastName']) ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($profile['userName']) ?></p>
        <p><strong>Account Type:</strong> <?= htmlspecialchars($profile['accountType']) ?></p>
        <p><strong>Available Reward Points:</strong> <?= htmlspecialchars(number_format($profile['points'])) ?></p>
    </div>
</div>

<h3>Redemption History</h3>
<?php if (empty($redemptions)): ?>
    <p>You have not redeemed any gift cards yet.</p>
<?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Gift Card</th>
                <th>Value</th>
                <th>Points Redeemed</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($redemptions as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['date']) ?></td>
                    <td><?= htmlspecialchars($r['cardName']) ?></td>
                    <td>$<?= htmlspecialchars(number_format($r['cardValue'], 2)) ?></td>
                    <td><?= htmlspecialchars(number_format($r['pointsRedeemed'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<div class="nav-links">
    <a href="redeem.php" class="button-link">Redeem a Gift Card</a>
</div>
<?php require_once 'includes/footer.php'; ?>
