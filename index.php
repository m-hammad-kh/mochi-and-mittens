<?php
require_once __DIR__ . '/includes/bootstrap.php';

$title = 'Mochi & Mittens';
$active = 'home';
$featured = db()->query('SELECT name, price, image FROM products WHERE featured = 1 AND active = 1 ORDER BY product_id LIMIT 4')->fetchAll();
$categories = db()->query('SELECT category_id, name FROM categories ORDER BY category_id')->fetchAll();
$categoryCopy = [
    'Pocket Kittens' => ['mochi.webp', 'Tiny friends for desks and tote bags.'],
    'Cuddle Cats' => ['mittens.webp', 'Round, soft plushies made for cuddling.'],
    'Sleepy Cats' => ['cloud.webp', 'Floppy pillow cats for slow afternoons.'],
];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/home-hero.html';
?>

<section class="container section-space" aria-labelledby="featured-title">
    <div class="section-heading">
        <div><h2 id="featured-title">Meet the favorites</h2><p>Four very good cats, ready to make themselves at home.</p></div>
        <a class="text-link" href="<?= e(url('shop.php')) ?>">See all plushies</a>
    </div>
    <div class="featured-grid">
        <?php foreach ($featured as $product): ?>
            <article class="featured-card">
                <a class="featured-photo" href="<?= e(url('shop.php?q=' . rawurlencode($product['name']))) ?>">
                    <img src="<?= e(url($product['image'])) ?>" alt="<?= e($product['name']) ?> cat plush" width="420" height="420" loading="lazy">
                </a>
                <div class="featured-info">
                    <h3><a href="<?= e(url('shop.php?q=' . rawurlencode($product['name']))) ?>"><?= e($product['name']) ?></a></h3>
                    <p><?= e(price_label($product['price'])) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="container section-space" aria-labelledby="collections-title">
    <div class="section-heading"><div><h2 id="collections-title">Find your kind of cozy</h2><p>Little, cuddly, or ready for a nap.</p></div></div>
    <div class="collection-grid">
        <?php foreach ($categories as $category): ?>
            <?php if (isset($categoryCopy[$category['name']])): ?>
                <?php [$image, $description] = $categoryCopy[$category['name']]; ?>
                <a class="collection-card" href="<?= e(url('shop.php?category=' . (int) $category['category_id'])) ?>">
                    <img src="<?= e(url('assets/images/' . $image)) ?>" alt="" width="420" height="420" loading="lazy">
                    <span><strong><?= e($category['name']) ?></strong><span><?= e($description) ?></span></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="container section-space">
    <div class="home-note">
        <img src="<?= e(url('assets/images/gifting.webp')) ?>" alt="A tiny ivory cat plush in a pink gift bag" width="480" height="480" loading="lazy">
        <div><p class="eyebrow">The Journal</p><h2>A little more cozy</h2><p>Read about keeping your plush soft, picking a gift, and making a small corner of the room feel like yours.</p>
            <a class="button secondary" href="<?= e(url('blog.php')) ?>">Read the Journal</a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
