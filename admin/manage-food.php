<?php
require_once '../config/db.php';
require_once '../includes/layout.php';
require_admin();

$categories = ['Breakfast', 'Lunch', 'Snacks', 'Drinks'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM foods WHERE id = ?')->execute([$id]);
        $message = 'Food deleted.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $category = $_POST['category'] ?? '';
        $price = (float)($_POST['price'] ?? 0);
        $data = [$name, $category, trim($_POST['description'] ?? ''), trim($_POST['emoji'] ?? '') ?: '🍴', $price, isset($_POST['available']) ? 1 : 0];
        if ($name !== '' && in_array($category, $categories, true) && $price > 0 && $price < 100000) {
            if ($id) {
                $data[] = $id;
                $pdo->prepare('UPDATE foods SET name=?, category=?, description=?, emoji=?, price=?, available=? WHERE id=?')->execute($data);
            } else {
                $pdo->prepare('INSERT INTO foods (name,category,description,emoji,price,available) VALUES (?,?,?,?,?,?)')->execute($data);
            }
            $message = 'Food saved.';
        } else {
            $message = 'Enter a name, category and valid price.';
        }
    }
}
$edit = null;
if (isset($_GET['edit'])) {
    $q = $pdo->prepare('SELECT * FROM foods WHERE id = ?');
    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch() ?: null;
}
$foods = $pdo->query('SELECT * FROM foods ORDER BY id')->fetchAll();
page_header('Manage Food Menu', '../');
?>
<main class="page">
    <small class="eyebrow">CANTEEN CONTROL</small>
    <div class="title-row"><h1>Manage Food Menu</h1><a class="btn big" href="manage-food.php#form">+ Add New Food</a></div>
    <?php if ($message): ?><div class="alert ok"><?= e($message) ?></div><?php endif; ?>
    <form id="form" class="panel form-grid" method="post" action="manage-food.php">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <h2>🍴 <?= $edit ? 'Edit Food' : 'Add New Food' ?></h2>
        <label class="half">Food Name<input name="name" maxlength="120" required placeholder="Enter food name" value="<?= e($edit['name'] ?? '') ?>"></label>
        <label class="half">Category<select name="category" required><option value="">Select Category</option>
            <?php foreach ($categories as $c): ?><option <?= ($edit['category'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?>
        </select></label>
        <label>Price (₹)<input type="number" name="price" min="1" step="0.01" required placeholder="Enter price" value="<?= e($edit['price'] ?? '') ?>"></label>
        <label>Emoji<input name="emoji" maxlength="12" value="<?= e($edit['emoji'] ?? '🍔') ?>"></label>
        <label class="half">Description<input name="description" maxlength="255" placeholder="Enter food description" value="<?= e($edit['description'] ?? '') ?>"></label>
        <label class="check"><input type="checkbox" name="available" <?= !$edit || $edit['available'] ? 'checked' : '' ?>> Available for ordering</label>
        <button class="btn">💾 Save Food</button>
    </form>
    <section class="panel"><h2>Current Menu</h2>
        <div class="table"><table>
            <tr><th>Food</th><th>Category</th><th>Price (₹)</th><th>Available</th><th>Actions</th></tr>
            <?php foreach ($foods as $f): ?>
            <tr>
                <td><?= e($f['emoji']) ?> <?= e($f['name']) ?></td>
                <td><?= e($f['category']) ?></td>
                <td><b><?= money($f['price']) ?></b></td>
                <td><span class="pill <?= $f['available'] ? '' : 'No' ?>"><?= $f['available'] ? 'Yes' : 'No' ?></span></td>
                <td>
                    <a class="small-btn" href="?edit=<?= (int)$f['id'] ?>#form">Edit</a>
                    <form class="inline" method="post" action="manage-food.php" data-confirm="Delete this food?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="small-btn del">Delete</button></form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table></div>
    </section>
</main>
<?php page_footer('../'); ?>
