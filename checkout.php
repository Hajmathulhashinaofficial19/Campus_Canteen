<?php
require_once 'config/db.php';
require_once 'includes/layout.php';

[$items, $total] = cart_items($pdo);
if (!$items) { header('Location: cart.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name  = trim($_POST['student_name'] ?? '');
    $sid   = trim($_POST['student_id'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    if ($name === '' || $sid === '' || !preg_match('/^[0-9+\-\s]{7,15}$/', $phone)) {
        $error = 'Enter your name, ID and a valid phone number.';
    } else {
        $orderNo = 'ORD-' . strtoupper(bin2hex(random_bytes(3)));
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO orders (order_no,student_name,student_id,phone,notes,total) VALUES (?,?,?,?,?,?)')
            ->execute([$orderNo, $name, $sid, $phone, $notes, $total]);
        $orderId = $pdo->lastInsertId();
        $line = $pdo->prepare('INSERT INTO order_items (order_id,food_id,food_name,quantity,unit_price) VALUES (?,?,?,?,?)');
        foreach ($items as $f) $line->execute([$orderId, $f['id'], $f['name'], $f['qty'], $f['price']]);
        $pdo->commit();
        $_SESSION['cart'] = [];
        $_SESSION['last_order'] = $orderNo;
        header('Location: my-orders.php?order=' . urlencode($orderNo));
        exit;
    }
}
page_header('Checkout');
?>
<main class="page">
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="checkout">
    <?= csrf_field() ?>
    <section class="panel green">
        <h2>📋 Checkout Details</h2>
        <label>Full Name<input name="student_name" maxlength="100" required placeholder="Enter your full name" value="<?= e($_POST['student_name'] ?? '') ?>"></label>
        <label>Student/Staff ID<input name="student_id" maxlength="40" required placeholder="Enter your ID" value="<?= e($_POST['student_id'] ?? '') ?>"></label>
        <label>Phone Number<input name="phone" type="tel" maxlength="15" required placeholder="Enter your phone number" value="<?= e($_POST['phone'] ?? '') ?>"></label>
        <label>Special Instructions ( Optional )<input name="notes" maxlength="500" placeholder="Any special requests for your order" value="<?= e($_POST['notes'] ?? '') ?>"></label>
        <h3>Payment Method</h3>
        <div class="pay">✅ Pay at canteen counter</div>
    </section>
    <section class="panel green">
        <h2>🛍️ Order Summary</h2>
        <?php foreach ($items as $item): ?>
            <div class="line"><?= food_picture($item) ?><div><b><?= e($item['name']) ?></b><small>x <?= $item['qty'] ?></small></div><b><?= money($item['line_total']) ?></b></div>
        <?php endforeach; ?>
        <div class="total"><span>Grand Total</span><strong><?= money($total) ?></strong></div>
        <button class="btn wide">Place Order →</button>
    </section>
</form>
</main>
<?php page_footer(); ?>
