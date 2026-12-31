<?php
require_once '../config/db.php';
require_once '../includes/layout.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $q = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
    $q->execute([trim($_POST['username'] ?? '')]);
    $admin = $q->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}
page_header('Admin Login', '../');
?>
<main class="page"><div class="login-box">
    <h1>Admin Login</h1>
    <form class="panel" method="post">
        <?= csrf_field() ?>
        <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
        <label>Username<input name="username" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="btn wide">Login</button>
        <a class="link" href="../index.php">← Back to Website</a>
    </form>
</div></main>
<?php page_footer('../'); ?>
