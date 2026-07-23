<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "Search Customer by Name";
$showHero  = false;
include __DIR__ . '/includes/header.php';

$error   = "";
$results = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $result] = validate_string($_POST['name'] ?? '', 1, 100);
    if (!$ok) {
        $error = $result;
    } else {
        $stmt = $pdo->prepare("SELECT id, name, city, salary FROM customers WHERE name LIKE ? ORDER BY name");
        $stmt->execute(['%' . $result . '%']);
        $results = $stmt->fetchAll();
    }
}
?>
<div class="container">
    <h2>Search customers by name</h2>

    <form class="simple-form" method="post" action="page6_search_customer.php">
        <label for="name">Customer name</label>
        <input type="text" id="name" name="name" maxlength="100"
               value="<?= h($_POST['name'] ?? '') ?>" required>
        <button type="submit">Search</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($results !== null): ?>
        <?php if ($results): ?>
            <table>
                <tr><th>ID</th><th>Name</th><th>City</th><th>Salary</th></tr>
                <?php foreach ($results as $c): ?>
                    <tr>
                        <td><?= h($c['id']) ?></td>
                        <td><?= h($c['name']) ?></td>
                        <td><?= h($c['city']) ?></td>
                        <td><?= number_format($c['salary'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="empty">No customers found with that name.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
