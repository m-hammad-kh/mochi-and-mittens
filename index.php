<?php
require_once __DIR__ . '/includes/bootstrap.php';

$title = 'Mochi & Mittens';
$active = 'home';
$featured = db()->query('SELECT name, description, price, image FROM products WHERE featured = 1 AND active = 1 ORDER BY product_id LIMIT 4')->fetchAll();
$categories = db()->query('SELECT category_id, name FROM categories ORDER BY category_id')->fetchAll();
$categoryCopy = [
    'Pocket Kittens' => ['mochi.webp', 'Tiny friends for desks and tote bags.'],
    'Cuddle Cats' => ['mittens.webp', 'Round, soft plushies made for cuddling.'],
    'Sleepy Cats' => ['cloud.webp', 'Floppy pillow cats for slow afternoons.'],
];
$slides = [
    ['Soft cat plushies', 'Small paws.', 'Big hugs.', 'Pocket kittens, plump cuddle cats, and sleepy pillows. Find a soft friend to keep close.', 'hero.webp', 'Ivory, lilac and orange cat plushies on a soft pink blanket', 'Shop the plushies', 'shop.php'],
    ['The Sleepy Cats collection', 'Paws tucked.', 'Nap ready.', 'Meet the quietest little cats in the shop, from curled-up Cloud to floppy Toffee.', 'naps.webp', 'Ivory sleeping cat plush resting on blush bedding', 'Meet the sleepy cats', 'shop.php?category=' . ($categories[2]['category_id'] ?? '')],
    ['Little gifts', 'A tiny cat.', 'A big smile.', 'Pick a plush for a friend, tuck in a note, and make an ordinary day a little softer.', 'gifting.webp', 'Ivory cat plush peeking out of a pink gift bag', 'Browse gifts', 'shop.php'],
];
require __DIR__ . '/includes/header.php';
?>
<section class="home-hero" data-slider aria-label="Featured collections">
    <div class="container hero-inner">
        <?php foreach ($slides as $index => [$eyebrow, $first, $second, $copy, $image, $alt, $cta, $link]): ?>
            <div class="hero-slide" data-slide<?= $index > 0 ? ' hidden' : '' ?>>
                <div class="hero-copy">
                    <p class="eyebrow"><?= e($eyebrow) ?></p>
                    <h<?= $index === 0 ? '1' : '2' ?>><?= e($first) ?><em><?= e($second) ?></em></h<?= $index === 0 ? '1' : '2' ?>>
                    <p><?= e($copy) ?></p>
                    <a class="button primary" href="<?= e(url($link)) ?>"><?= e($cta) ?></a>
                </div>
                <div class="hero-art">
                    <img src="<?= e(url('assets/images/' . $image)) ?>" alt="<?= e($alt) ?>" <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="slide-controls" aria-label="Slideshow controls">
            <button type="button" class="slide-arrow" data-slide-prev aria-label="Previous slide"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14 6-6 6 6 6"/></svg></button>
            <?php foreach ($slides as $index => $slide): ?>
                <button type="button" class="slide-dot" data-slide-to="<?= $index ?>" aria-label="Show slide <?= $index + 1 ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button>
            <?php endforeach; ?>
            <button type="button" class="slide-arrow" data-slide-next aria-label="Next slide"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m10 6 6 6-6 6"/></svg></button>
            <span class="sr-only" data-slider-status aria-live="polite"></span>
        </div>
    </div>
</section>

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
