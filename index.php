<?php
require_once __DIR__ . '/includes/validate.php';
session_start();
$pageTitle = "Home";
$showHero  = true;
include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h2>Welcome<?= !empty($_SESSION['customer_name']) ? ", " . h($_SESSION['customer_name']) : "" ?> 👋</h2>
    <p>This is a small demo site built on top of a MySQL database. Use the navbar above
       to explore the different reports and search forms (customers, orders, products,
       and employees).</p>
    <?php if (empty($_SESSION['customer_id'])): ?>
        <p class="hint">You need to <a href="login.php">log in</a> to access the report pages.</p>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
