<?php
require_once 'config/db.php';
require_once 'includes/layout.php';

$orderNo = strtoupper(ltrim(trim((string)($_GET['order'] ?? $_SESSION['last_order'] ?? '')), '#'));
$order = null;
if ($orderNo !== '') {
    $q = $pdo->prepare('SELECT * FROM orders WHERE order_no = ?');
    $q->execute([$orderNo]);
    $order = $q->fetch();
}
page_header('Order Tracking');
?>
<link rel="stylesheet" href="assets/css/tracking.css">
<main class="page track-page">
    <small class="eyebrow">ORDER STATUS</small>
    <h1>TRACK YOUR ORDER</h1>
    <p class="hint">Stay updated on your food order.</p>

    <form class="finder" method="get">
        <input name="order" required placeholder="Order number (example: ORD-002)" value="<?= e($orderNo) ?>">
        <button class="btn">Find Order</button>
    </form>

<?php if ($order):
    // How many steps are finished, and which step is in progress
    [$done, $current, $message] = [
        'Pending'   => [1, 1, 'Waiting for the canteen to confirm your order.'],
        'Preparing' => [2, 2, 'Your order is being prepared.'],
        'Ready'     => [2, 2, 'Your order is ready. Collect it at the counter.'],
        'Completed' => [4, -1, 'Your order has been delivered.'],
        'Cancelled' => [0, -1, 'This order was cancelled.'],
    ][$order['status']];
    $placed = strtotime($order['created_at']);
    $steps = [['📋', 'Order Placed'], ['✓', 'Order Confirmed'], ['👨‍🍳', 'Preparing/On the way'], ['📦', 'Delivered']];
    $q = $pdo->prepare('SELECT i.*, f.image, f.emoji FROM order_items i LEFT JOIN foods f ON f.id = i.food_id WHERE i.order_id = ?');
    $q->execute([$order['id']]);
?>
    <section class="card">
        <div class="info">
            <div><i>🧾</i><p>Order ID<strong>#<?= e($order['order_no']) ?></strong></p></div>
            <div><i>📅</i><p>Order Date<strong><?= date('d M Y', $placed) ?></strong></p></div>
            <div><i>✅</i><p>Order Status<strong><?= e($order['status']) ?></strong></p></div>
        </div>

        <h2>Order Tracking</h2>
        <ol class="timeline">
            <?php foreach ($steps as $n => [$icon, $label]): ?>
                <li class="<?= $n < $done ? 'done' : ($n === $current ? 'current' : '') ?>">
                    <i><?= $icon ?></i>
                    <b><?= $label ?></b>
                    <span><?= $n === 0 ? date('d M Y', $placed) : '--' ?></span>
                    <span><?= $n === 0 ? date('h:i A', $placed) : '--' ?></span>
                    <?php if ($n === $current): ?><em><?= e($message) ?></em><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
        <?php if ($current === -1): ?><p class="final"><?= e($message) ?></p><?php endif; ?>

        <div class="bottom">
            <div class="summary-card">
                <h3>🛍️ Order Summary</h3>
                <?php foreach ($q as $item): $item['name'] = $item['food_name']; ?>
                    <div class="line"><?= food_picture($item) ?><div><b><?= e($item['name']) ?></b><small>x <?= (int)$item['quantity'] ?></small></div><b><?= money($item['quantity'] * $item['unit_price']) ?></b></div>
                <?php endforeach; ?>
                <div class="total"><span>Grand Total</span><strong><?= money($order['total']) ?></strong></div>
            </div>
            <aside class="help">
                <h3>🎧 Need Help?</h3>
                <p>If you have any issues with your order, please contact our support team.</p>
                <div class="phone">📞 +91 XXXXX XXXXX</div>
            </aside>
        </div>
    </section>
<?php elseif ($orderNo !== ''): ?>
    <div class="alert">No order found with that number.</div>
<?php endif; ?>
</main>
<?php page_footer(); ?>
