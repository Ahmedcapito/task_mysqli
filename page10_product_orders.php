<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "Product Sales Detail";
$showHero  = false;
include __DIR__ . '/includes/header.php';

$error       = "";
$product     = null;
$timesSold   = 0;
$orderIds    = [];
$buyers      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $result] = validate_int($_POST['product_id'] ?? '', 1, 999999);
    if (!$ok) {
        $error = $result;
    } else {
        $stmt = $pdo->prepare("SELECT id, name FROM products WHERE id = ?");
        $stmt->execute([$result]);
        $product = $stmt->fetch();

        if (!$product) {
            $error = "No product found with ID $result.";
        } else {
            // how many times it was sold (number of order lines containing it)
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
            $stmt->execute([$result]);
            $timesSold = (int)$stmt->fetchColumn();

            // every order id that contains this product
            $stmt = $pdo->prepare("SELECT DISTINCT order_id FROM order_items WHERE product_id = ? ORDER BY order_id");
            $stmt->execute([$result]);
            $orderIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // every customer who bought it, richest to poorest
            $sql = "SELECT DISTINCT c.name, c.salary
                    FROM customers c
                    JOIN orders o ON o.customer_id = c.id
                    JOIN order_items oi ON oi.order_id = o.id
                    WHERE oi.product_id = ?
                    ORDER BY c.salary DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$result]);
            $buyers = $stmt->fetchAll();
        }
    }
}
?>
<div class="container">
    <h2>Product sales detail</h2>

    <form class="simple-form" method="post" action="page10_product_orders.php">
        <label for="product_id">Product ID</label>
        <input type="text" id="product_id" name="product_id" maxlength="10"
               value="<?= h($_POST['product_id'] ?? '') ?>" required>
        <button type="submit">Submit</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($product): ?>
        <h3 style="margin-top:20px;"><?= h($product['name']) ?></h3>
        <p>Sold in <?= $timesSold ?> order(s).</p>

        <p><strong>Order IDs:</strong>
            <?= $orderIds ? h(implode(', ', $orderIds)) : 'none' ?>
        </p>

        <p><strong>Buyers (richest to poorest):</strong></p>
        <?php if ($buyers): ?>
            <table>
                <tr><th>Customer</th><th>Salary</th></tr>
                <?php foreach ($buyers as $b): ?>
                    <tr>
                        <td><?= h($b['name']) ?></td>
                        <td><?= number_format($b['salary'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="empty">No one has bought this product yet.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
