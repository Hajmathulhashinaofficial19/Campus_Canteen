<?php
function page_header(string $title, string $base = ''): void {
    $count = array_sum($_SESSION['cart']); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | Campus Canteen</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="top">
    <a class="brand" href="<?= $base ?>index.php">🍽️ Campus Canteen</a>
    <nav>
        <a href="<?= $base ?>index.php">Home</a>
        <a href="<?= $base ?>index.php#menu">Menu</a>
        <a href="<?= $base ?>my-orders.php">My Orders</a>
        <a href="<?= $base ?>cart.php">Cart<?= $count ? " ($count)" : '' ?></a>
        <a href="#contact">Contact</a>
    </nav>
    <?php if (!empty($_SESSION['admin_id'])): ?>
        <a class="btn login" href="<?= $base ?>admin/logout.php">👤 Logout</a>
    <?php else: ?>
        <a class="btn login" href="<?= $base ?>admin/login.php">👤 Login</a>
    <?php endif; ?>
</header>
<?php }

function page_footer(string $base = ''): void { ?>
<footer id="contact">
    <div><b class="logo">🍴 Campus Canteen</b><span>Fresh Food, Happy Mood!</span></div>
    <div><b>QUICK LINKS</b><a href="<?= $base ?>index.php">Home</a><a href="<?= $base ?>index.php#menu">Menu</a><a href="<?= $base ?>my-orders.php">My Orders</a><a href="<?= $base ?>cart.php">Cart</a></div>
    <div><b>ABOUT US</b><span>About Campus Canteen</span><span>Fresh and hygienic food</span><span>Affordable student meals</span></div>
    <div><b>CONTACT US</b><span>Email</span><span>Phone</span></div>
    <small>© <?= date('Y') ?> Campus Canteen. All Rights Reserved.</small>
</footer>
<script src="<?= $base ?>assets/js/script.js"></script>
</body>
</html>
<?php }
