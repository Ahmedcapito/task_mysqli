<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "High Salary Customers";
$showHero  = false;
include __DIR__ . '/includes/header.php';

$stmt = $pdo->query("SELECT id, name, city, salary FROM customers WHERE salary > 20000 ORDER BY salary DESC");
$customers = $stmt->fetchAll();
?>
<div class="container">
    <h2>Customers with salary greater than 20,000</h2>

    <?php if ($customers): ?>
        <table>
            <tr><th>ID</th><th>Name</th><th>City</th><th>Salary</th></tr>
            <?php foreach ($customers as $c): ?>
                <tr>
                    <td><?= h($c['id']) ?></td>
                    <td><?= h($c['name']) ?></td>
                    <td><?= h($c['city']) ?></td>
                    <td><?= number_format($c['salary'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="empty">No customers found.</p>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
