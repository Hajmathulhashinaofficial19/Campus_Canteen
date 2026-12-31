<?php
require_once 'config/db.php';
require_once 'includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if (isset($_POST['remove'])) {
        unset($_SESSION['cart'][(int)$_POST['remove']]);
    } elseif ($action === 'add') {
        $id = (int)($_POST['food_id'] ?? 0);
        $q = $pdo->prepare('SELECT id FROM foods WHERE id=? AND available=1');
        $q->execute([$id]);
        if ($q->fetch()) $_SESSION['cart'][$id] = min(30, (int)($_SESSION['cart'][$id] ?? 0) + 1);
    } elseif ($action === 'update') {
        foreach (($_POST['qty'] ?? []) as $foodId => $qty) {
            $foodId = (int)$foodId;
            $qty = max(0, min(30, (int)$qty));
            if ($qty === 0) unset($_SESSION['cart'][$foodId]);
            else $_SESSION['cart'][$foodId] = $qty;
        }
    }
    header('Location: cart.php');
    exit;
}

[$items, $total] = cart_items($pdo);
page_header('Shopping Cart');
?>
<main class="page cart-page">
    <small class="eyebrow">YOUR SELECTION</small>
    <h1>Shopping Cart</h1>
    <a class="back" href="index.php">← Continue Shopping</a>

<?php if (!$items): ?>
    <div class="box empty"><h3>Your cart is empty</h3><a class="btn" href="index.php">Browse menu</a></div>
<?php else: ?>
    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update">
        <div class="box table"><table>
            <thead><tr><th>Food</th><th>Price</th><th>Quantity</th><th>Total</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><div class="food">
                        <?= food_picture($item) ?>
                        <div><strong><?= e($item['name']) ?></strong><small><?= e($item['description'] ?? '') ?></small></div>
                    </div></td>
                    <td>₹<?= number_format((float)$item['price']) ?></td>
                    <td><div class="stepper">
                        <button type="button" data-step="-1" aria-label="Less">−</button>
                        <input type="number" min="0" max="30" name="qty[<?= (int)$item['id'] ?>]" value="<?= $item['qty'] ?>" aria-label="Quantity">
                        <button type="button" data-step="1" aria-label="More">+</button>
                    </div></td>
                    <td>₹<?= number_format($item['line_total']) ?></td>
                    <td><button class="remove" name="remove" value="<?= (int)$item['id'] ?>">Remove</button></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <div class="box summary">
            <button class="btn" type="submit">Update Cart</button>
            <div>Grand Total :<strong>₹<?= number_format($total) ?></strong></div>
            <a class="btn" href="checkout.php">Proceed to Checkout →</a>
        </div>
    </form>
<?php endif; ?>
</main>

<?php page_footer(); ?>
