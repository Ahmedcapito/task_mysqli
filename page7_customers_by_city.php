<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "Customers by City";
$showHero  = false;
include __DIR__ . '/includes/header.php';

// Build the list of cities that actually exist, for both the <select> and validation.
$cities = $pdo->query("SELECT DISTINCT city FROM customers ORDER BY city")->fetchAll(PDO::FETCH_COLUMN);

$error   = "";
$results = null;
$selectedCity = $_POST['city'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $result] = validate_in_list($selectedCity, $cities);
    if (!$ok) {
        $error = $result;
    } else {
        $stmt = $pdo->prepare("SELECT id, name, salary FROM customers WHERE city = ? ORDER BY name ASC");
        $stmt->execute([$result]);
        $results = $stmt->fetchAll();
    }
}
?>
<div class="container">
    <h2>Customers by city</h2>

    <form class="simple-form" method="post" action="page7_customers_by_city.php">
        <label for="city">City</label>
        <select id="city" name="city" required>
            <option value="">-- choose a city --</option>
            <?php foreach ($cities as $city): ?>
                <option value="<?= h($city) ?>" <?= $selectedCity === $city ? 'selected' : '' ?>><?= h($city) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Submit</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($results !== null): ?>
        <?php if ($results): ?>
            <table>
                <tr><th>ID</th><th>Name</th><th>Salary</th></tr>
                <?php foreach ($results as $c): ?>
                    <tr>
                        <td><?= h($c['id']) ?></td>
                        <td><?= h($c['name']) ?></td>
                        <td><?= number_format($c['salary'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="empty">No customers found in this city.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
