<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/validate.php';

$pageTitle = "Employees & Managers";
$showHero  = false;
include __DIR__ . '/includes/header.php';

$sql = "SELECT e.id, e.name AS employee_name, m.name AS manager_name
        FROM employees e
        LEFT JOIN employees m ON e.manager_id = m.id
        ORDER BY e.id";
$rows = $pdo->query($sql)->fetchAll();
?>
<div class="container">
    <h2>Employees and their managers (self-join)</h2>

    <?php if ($rows): ?>
        <table>
            <tr><th>Employee</th><th>Manager</th></tr>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= h($r['employee_name']) ?></td>
                    <td><?= $r['manager_name'] ? h($r['manager_name']) : '<span class="empty">No manager</span>' ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="empty">No data found.</p>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
