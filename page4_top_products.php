<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "Top Selling Products";
$showHero  = false;
include __DIR__ . '/includes/header.php';

$sql = "SELECT p.id, p.name,
               COALESCE(SUM(oi.quantity), 0)                AS total_qty,
               COALESCE(SUM(oi.quantity * p.price), 0)       AS total_revenue
        FROM products p
        LEFT JOIN order_items oi ON oi.product_id = p.id
        GROUP BY p.id, p.name
        ORDER BY total_qty DESC";
$rows = $pdo->query($sql)->fetchAll();
?>
<div class="container">
    <h2>Most sold products</h2>
    <p class="hint">Quantity sold and total revenue generated per product.</p>

    <?php if ($rows): ?>
        <table>
            <tr><th>Product</th><th>Quantity Sold</th><th>Revenue</th></tr>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= h($r['name']) ?></td>
                    <td><?= h($r['total_qty']) ?></td>
                    <td><?= number_format($r['total_revenue'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="empty">No data found.</p>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
