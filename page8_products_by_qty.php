<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "Products by Quantity Sold";
$showHero  = false;
include __DIR__ . '/includes/header.php';

$error   = "";
$results = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $result] = validate_int($_POST['min_qty'] ?? '', 100, 5000);
    if (!$ok) {
        $error = $result;
    } else {
        $sql = "SELECT p.name, SUM(oi.quantity) AS total_qty
                FROM products p
                JOIN order_items oi ON oi.product_id = p.id
                GROUP BY p.id, p.name
                HAVING SUM(oi.quantity) > ?
                ORDER BY total_qty DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$result]);
        $results = $stmt->fetchAll();
    }
}
?>
<div class="container">
    <h2>Products with total quantity sold above a given number</h2>

    <form class="simple-form" method="post" action="page8_products_by_qty.php">
        <label for="min_qty">Number (between 100 and 5000)</label>
        <input type="text" id="min_qty" name="min_qty" maxlength="4"
               value="<?= h($_POST['min_qty'] ?? '') ?>" required>
        <button type="submit">Submit</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($results !== null): ?>
        <?php if ($results): ?>
            <table>
                <tr><th>Product</th><th>Total Quantity Sold</th></tr>
                <?php foreach ($results as $r): ?>
                    <tr>
                        <td><?= h($r['name']) ?></td>
                        <td><?= h($r['total_qty']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="empty">No products exceed that quantity.</p>
            <p class="hint">Note: the demo data uses small quantities, so try a low number (e.g. 100) to see results.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
