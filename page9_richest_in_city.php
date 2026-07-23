<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "Richest Customers in a City";
$showHero  = false;
include __DIR__ . '/includes/header.php';

$error   = "";
$results = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $result] = validate_string($_POST['city'] ?? '', 1, 100);
    if (!$ok) {
        $error = $result;
    } else {
        $stmt = $pdo->prepare("SELECT id, name, salary FROM customers WHERE city = ? ORDER BY salary DESC LIMIT 3");
        $stmt->execute([$result]);
        $results = $stmt->fetchAll();
        if (!$results) {
            $error = "No customers found in that city.";
        }
    }
}
?>
<div class="container">
    <h2>Top 3 richest customers in a city</h2>

    <form class="simple-form" method="post" action="page9_richest_in_city.php">
        <label for="city">City name</label>
        <input type="text" id="city" name="city" maxlength="100"
               value="<?= h($_POST['city'] ?? '') ?>" required>
        <button type="submit">Submit</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($results): ?>
        <table>
            <tr><th>Rank</th><th>Name</th><th>Salary</th></tr>
            <?php foreach ($results as $i => $c): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= h($c['name']) ?></td>
                    <td><?= number_format($c['salary'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
