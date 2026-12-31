<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$host = 'localhost';
$db   = 'canteen_figma';
$user = 'root';
$pass = ''; // XAMPP default password is blank

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $ex) {
    exit('Database connection failed. Start MySQL and import database/canteen.sql.');
}
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function money($value): string { return '₹' . number_format((float)$value); }
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function verify_csrf(): void {
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        exit('Form expired. Go back, refresh and try again.');
    }
}
function require_admin(): void {
    if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
}
function food_picture(array $food): string {
    if (!empty($food['image'])) return '<img src="assets/img/' . e($food['image']) . '" alt="' . e($food['name']) . '">';
    return '<span class="thumb">' . e($food['emoji'] ?: '🍴') . '</span>';
}
function cart_items(PDO $pdo): array {
    if (!$_SESSION['cart']) return [[], 0];
    $ids = array_keys($_SESSION['cart']);
    $q = $pdo->prepare('SELECT * FROM foods WHERE available = 1 AND id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')');
    $q->execute($ids);
    $items = []; $total = 0;
    foreach ($q as $food) {
        $food['qty'] = (int)$_SESSION['cart'][$food['id']];
        $food['line_total'] = $food['qty'] * $food['price'];
        $total += $food['line_total'];
        $items[] = $food;
    }
    return [$items, $total];
}
