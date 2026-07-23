<?php if (!isset($_SESSION)) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($pageTitle) ? h($pageTitle) . " – QueryLand" : "QueryLand" ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>

<?php if (!empty($showHero)): ?>
<header class="hero">
    <h1>Welcome to MySQL</h1>
</header>
<?php endif; ?>
