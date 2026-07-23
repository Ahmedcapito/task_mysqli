<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "Customer by ID";
$showHero  = false;
include __DIR__ . '/includes/header.php';

$error    = "";
$customer = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $result] = validate_int($_POST['customer_id'] ?? '', 1, 999999);
    if (!$ok) {
        $error = $result;
    } else {
        $stmt = $pdo->prepare("SELECT id, name, city, salary FROM customers WHERE id = ?");
        $stmt->execute([$result]);
        $customer = $stmt->fetch();
        if (!$customer) {
            $error = "No customer found with ID $result.";
        }
    }
}
?>
<div class="container">
    <h2>Look up a customer by ID</h2>

    <form class="simple-form" method="post" action="page2_customer_by_id.php">
        <label for="customer_id">Customer ID</label>
        <input type="text" id="customer_id" name="customer_id" maxlength="10"
               value="<?= h($_POST['customer_id'] ?? '') ?>" required>
        <button type="submit">Search</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($customer): ?>
        <table>
            <tr><th>ID</th><th>Name</th><th>City</th><th>Salary</th></tr>
            <tr>
                <td><?= h($customer['id']) ?></td>
                <td><?= h($customer['name']) ?></td>
                <td><?= h($customer['city']) ?></td>
                <td><?= number_format($customer['salary'], 2) ?></td>
            </tr>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
