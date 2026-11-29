<?php
require_once 'includes/authorization.php';
requireRole(['Admin']);
require_once 'includes/db.php';
require_once 'includes/validation.php';

$error = '';
$createdCustomer = null;
$firstName = '';
$lastName = '';
$userName = '';
$accountType = 'Standard';
$points = '0';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName   = trim($_POST['firstName'] ?? '');
    $lastName    = trim($_POST['lastName'] ?? '');
    $userName    = trim($_POST['userName'] ?? '');
    $password    = $_POST['password'] ?? '';
    $accountType = $_POST['accountType'] ?? 'Standard';
    $points      = $_POST['points'] ?? '0';

    if (
        !validatePersonName($firstName) ||
        !validatePersonName($lastName) ||
        !validateUsername($userName) ||
        !validatePassword($password) ||
        !validateAccountType($accountType) ||
        !validateNonNegativeInt($points)
    ) {
        $error = "Please enter valid customer details (username: 3-50 letters/numbers/underscores; password: at least 6 characters; starting points: 0 or greater).";
    } else {
        $check = $pdo->prepare("SELECT COUNT(*) FROM USER WHERE userName = ?");
        $check->execute([$userName]);

        if ((int)$check->fetchColumn() > 0) {
            $error = "That username is already in use. Please choose another.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            try {
                $pdo->beginTransaction();

                $stmtUser = $pdo->prepare(
                    "INSERT INTO USER (userName, password, firstName, lastName, role) VALUES (?, ?, ?, ?, 'Customer')"
                );
                $stmtUser->execute([$userName, $hashedPassword, $firstName, $lastName]);
                $newUserId = (int)$pdo->lastInsertId();

                $stmtAcct = $pdo->prepare(
                    "INSERT INTO ACCOUNT (userId, accountType, points) VALUES (?, ?, ?)"
                );
                $stmtAcct->execute([$newUserId, $accountType, (int)$points]);

                $pdo->commit();

                $createdCustomer = [
                    'firstName'   => $firstName,
                    'lastName'    => $lastName,
                    'userName'    => $userName,
                    'role'        => 'Customer',
                    'accountType' => $accountType,
                    'points'      => (int)$points,
                ];

                // Clear form fields on success
                $firstName = '';
                $lastName = '';
                $userName = '';
                $accountType = 'Standard';
                $points = '0';
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = "An error occurred while creating the customer account.";
            }
        }
    }
}

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<h2>Add New Customer</h2>

<?php if ($error): ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if ($createdCustomer): ?>
    <div class="success-msg">
        <h3>Customer Created Successfully</h3>
        <p><strong>Name:</strong> <?= htmlspecialchars($createdCustomer['firstName'] . ' ' . $createdCustomer['lastName']) ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($createdCustomer['userName']) ?></p>
        <p><strong>Role:</strong> <?= htmlspecialchars($createdCustomer['role']) ?></p>
        <p><strong>Account Type:</strong> <?= htmlspecialchars($createdCustomer['accountType']) ?></p>
        <p><strong>Starting Points:</strong> <?= htmlspecialchars(number_format($createdCustomer['points'])) ?></p>
    </div>
<?php endif; ?>

<form action="cust-add.php" method="POST">
    <label for="firstName">First Name:</label>
    <input type="text" id="firstName" name="firstName" value="<?= htmlspecialchars($firstName) ?>" required>

    <label for="lastName">Last Name:</label>
    <input type="text" id="lastName" name="lastName" value="<?= htmlspecialchars($lastName) ?>" required>

    <label for="userName">Username:</label>
    <input type="text" id="userName" name="userName" value="<?= htmlspecialchars($userName) ?>" required>

    <label for="password">Password (min 6 characters):</label>
    <input type="password" id="password" name="password" minlength="6" required>

    <label for="accountType">Account Type:</label>
    <select id="accountType" name="accountType" required>
        <option value="Standard" <?= $accountType === 'Standard' ? 'selected' : '' ?>>Standard</option>
        <option value="Premium" <?= $accountType === 'Premium' ? 'selected' : '' ?>>Premium</option>
    </select>

    <label for="points">Starting Points:</label>
    <input type="number" id="points" name="points" min="0" value="<?= htmlspecialchars($points) ?>" required>

    <button type="submit">Create Customer</button>
</form>
<div class="nav-links">
    <a href="card-list.php" class="button-link button-secondary">Cancel</a>
</div>
<?php require_once 'includes/footer.php'; ?>
