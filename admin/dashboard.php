<?php
require_once '../config/db.php';
require_once '../includes/layout.php';
require_admin();

$statuses = ['Pending', 'Preparing', 'Ready', 'Completed', 'Cancelled'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (in_array($_POST['status'] ?? '', $statuses, true)) {
        $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$_POST['status'], (int)$_POST['order_id']]);
    }
    header('Location: dashboard.php');
    exit;
}
// Unfinished orders first, newest first
$orders = $pdo->query("SELECT * FROM orders ORDER BY status IN ('Completed','Cancelled'), created_at DESC, id LIMIT 100")->fetchAll();
$count = $pdo->query('SELECT COUNT(*) FROM foods')->fetchColumn();
page_header('Admin Dashboard', '../');
?>
<main class="page">
    <small class="eyebrow">CANTEEN CONTROL</small>
    <div class="title-row"><h1>Admin Dashboard</h1></div>
    <div class="actions"><a class="btn" href="manage-food.php">☰ Manage Food Menu</a><span class="count">🛍️ <?= (int)$count ?> menu items</span></div>
    <section class="panel"><h2>Recent Orders</h2>
        <div class="table"><table>
            <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Update</th></tr>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td><b>#<?= e($o['order_no']) ?></b></td>
                <td><?= e($o['student_name']) ?><?php if ($o['notes']): ?><br><small><?= e($o['notes']) ?></small><?php endif; ?></td>
                <td><b><?= money($o['total']) ?></b></td>
                <td><select class="pill <?= e($o['status']) ?>" name="status" form="order<?= (int)$o['id'] ?>" aria-label="Status">
                    <?php foreach ($statuses as $s): ?><option <?= $s === $o['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
                </select></td>
                <td><form method="post" id="order<?= (int)$o['id'] ?>"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>"><button class="btn">Save</button></form></td>
            </tr>
            <?php endforeach; ?>
        </table></div>
    </section>
</main>
<?php page_footer('../'); ?>
