<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "Orders per Customer";
$showHero  = false;
include __DIR__ . '/includes/header.php';

$sql = "SELECT c.id, c.name, COUNT(o.id) AS orders_count
        FROM customers c
        LEFT JOIN orders o ON o.customer_id = c.id
        GROUP BY c.id, c.name
        ORDER BY orders_count DESC";
$rows = $pdo->query($sql)->fetchAll();
?>
<div class="container">
    <h2>Number of orders per customer</h2>

    <?php if ($rows): ?>
        <table>
            <tr><th>Customer</th><th>Orders</th></tr>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= h($r['name']) ?></td>
                    <td><?= h($r['orders_count']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="empty">No data found.</p>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
