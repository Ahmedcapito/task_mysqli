<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';
session_start();

// already logged in? go home
if (!empty($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawId   = $_POST['customer_id'] ?? '';
    $rawPass = $_POST['password']    ?? '';

    [$idOk, $idResult]   = validate_int($rawId, 1, 999999);
    [$passOk, $passResult] = validate_string($rawPass, 3, 255);

    if (!$idOk) {
        $error = $idResult;
    } elseif (!$passOk) {
        $error = $passResult;
    } else {
        $stmt = $pdo->prepare("SELECT id, name, password FROM customers WHERE id = ?");
        $stmt->execute([$idResult]);
        $customer = $stmt->fetch();

        if ($customer && password_verify($passResult, $customer['password'])) {
            $_SESSION['customer_id']   = $customer['id'];
            $_SESSION['customer_name'] = $customer['name'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid customer ID or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login – QueryLand</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="login-box">
    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <form class="simple-form" method="post" action="login.php">
        <label for="customer_id">Customer ID</label>
        <input type="text" id="customer_id" name="customer_id" maxlength="10" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="255" required>

        <button type="submit">Log in</button>
    </form>
    <p class="hint">Demo accounts: any customer ID from 1 to 10, password: <b>123456</b></p>
</div>
</body>
</html>
