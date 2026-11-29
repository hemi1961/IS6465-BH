<?php if (isset($_SESSION['userId'])): ?>
<div class="user-bar">
    Logged in as <strong><?= htmlspecialchars($_SESSION['userName']) ?></strong>
    (<?= htmlspecialchars($_SESSION['role']) ?>)
</div>
<div class="nav-links" style="margin-bottom: 20px;">
    <a href="card-list.php" class="button-link">Gift Card List</a>
    <?php if ($_SESSION['role'] === 'Admin'): ?>
        <a href="card-add.php" class="button-link">Add Gift Card</a>
        <a href="cust-add.php" class="button-link">Add Customer</a>
    <?php elseif ($_SESSION['role'] === 'Customer'): ?>
        <a href="customer-profile.php" class="button-link">My Profile</a>
        <a href="redeem.php" class="button-link">Redeem Gift Card</a>
    <?php endif; ?>
    <a href="logout.php" class="button-link button-secondary">Logout</a>
</div>
<?php endif; ?>
