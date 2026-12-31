<?php
require_once 'config/db.php';
require_once 'includes/layout.php';

$popular = [ // name, description, price, image
    ['Chicken Burger', 'Juicy chicken patty with fresh veggies', 80, 'burger'],
    ['Veg Fried Rice', 'Flavorful rice with mixed vegetables', 70, 'rice'],
    ['Veg Noodles', 'Stir fried noodles with vegetables', 60, 'noodles'],
    ['Lime Juice', 'Fresh lime with a hint of mint', 30, 'lime'],
];
$categories = [
    'Breakfast' => 'Start your day right', 'Lunch' => 'Healthy & tasty meals',
    'Snacks' => 'Perfect for cravings', 'Drinks' => 'Refreshing & cool',
];
$trust = [
    ['🚚', 'Fast Delivery', 'On campus in minutes'], ['✅', 'Best Quality', 'Fresh & hygienic food'],
    ['🏷️', 'Best Prices', 'Affordable for students'], ['🛡️', 'Secure Payment', '100% safe and secure'],
];

$foods = $pdo->query('SELECT * FROM foods WHERE available = 1 ORDER BY id')->fetchAll();
$byName = array_column($foods, null, 'name');
$selected = is_string($_GET['category'] ?? null) ? $_GET['category'] : '';

function add_button(?array $food): void {
    if (!$food) { echo '<button class="btn" disabled>Not available</button>'; return; } ?>
    <form method="post" action="cart.php">
        <?= csrf_field() ?>
        <input type="hidden" name="food_id" value="<?= (int)$food['id'] ?>">
        <button class="btn" name="action" value="add">Add to cart</button>
    </form>
<?php }
page_header('Home');
?>
<main class="page">
    <h1>Fresh Food, Happy Mood !</h1>
    <p class="lead">Your campus favourites, just a click away.</p>

    <section class="hero">
        <div>
            <h2>Good Food.<br>Great Moments.</h2>
            <p>Order your favourite meals from your campus canteen.</p>
            <p>Fresh, tasty and just a click away!</p>
            <a class="btn big" href="#popular">Order Now</a>
        </div>
        <img src="assets/img/hero.jpg" alt="Paneer and vegetable bowl">
    </section>

    <section class="trust">
        <?php foreach ($trust as [$icon, $title, $text]): ?>
            <div><i><?= $icon ?></i><span><strong><?= e($title) ?></strong><?= e($text) ?></span></div>
        <?php endforeach; ?>
    </section>

    <section id="menu" class="center">
        <h3>Explore Our Menu</h3>
        <div class="divider"><b></b>👨‍🍳<b></b>👨‍🍳<b></b></div>
        <p>Choose from a wide variety of delicious food categories</p>
        <div class="grid cats">
            <?php foreach ($categories as $name => $text): ?>
                <a href="index.php?category=<?= e($name) ?>#popular">
                    <img src="assets/img/<?= strtolower($name) ?>.jpg" alt="">
                    <strong><?= e($name) ?></strong><span><?= e($text) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="popular" class="center">
    <?php if (isset($categories[$selected])): ?>
        <h3><?= e($selected) ?></h3>
        <p><a href="index.php#popular">Show popular items</a></p>
        <div class="grid">
            <?php foreach ($foods as $food): if ($food['category'] !== $selected) continue; ?>
                <article>
                    <div class="emoji"><?= food_picture($food) ?></div>
                    <div class="body">
                        <h4><?= e($food['name']) ?></h4>
                        <p><?= e($food['description'] ?? '') ?></p>
                        <strong>₹ <?= number_format((float)$food['price']) ?></strong>
                        <?php add_button($food); ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <h3>Popular Food Items</h3>
        <p>Our most loved meals, freshly prepared for you</p>
        <div class="grid">
            <?php foreach ($popular as [$name, $text, $price, $img]): $food = $byName[$name] ?? null; ?>
                <article>
                    <img src="assets/img/<?= $img ?>.jpg" alt="<?= e($name) ?>">
                    <div class="body">
                        <h4><?= e($name) ?></h4>
                        <p><?= e($text) ?></p>
                        <strong>₹ <?= number_format((float)($food['price'] ?? $price)) ?></strong>
                        <?php add_button($food); ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    </section>
</main>

<?php page_footer(); ?>
