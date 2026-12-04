<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$title = 'Shop';
$active = 'shop';
$categories = db()->query('SELECT category_id, name FROM categories ORDER BY category_id')->fetchAll();
$products = db()->query(
    'SELECT p.product_id, p.name, p.description, p.price, p.stock, p.image,
            p.category_id, c.name AS category
     FROM products p
     JOIN categories c ON c.category_id = p.category_id
     WHERE p.active = 1
     ORDER BY p.featured DESC, p.product_id'
)->fetchAll();

// Prefill links coming from a category or a featured product on Home.
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
if (!in_array($categoryId, array_map('intval', array_column($categories, 'category_id')), true)) {
    $categoryId = 0;
}
$query = $_GET['q'] ?? '';
$query = is_string($query) ? trim(substr($query, 0, 80)) : '';
$matches = [];
foreach ($products as $product) {
    $searchText = $product['name'] . ' ' . $product['category'] . ' ' . $product['description'];
    $matches[$product['product_id']] = (!$categoryId || (int) $product['category_id'] === $categoryId)
        && ($query === '' || stripos($searchText, $query) !== false);
}
$visibleCount = count(array_filter($matches));

require __DIR__ . '/includes/header.php';
?>

<section class="page-head container">
    <p class="eyebrow">The plush shop</p>
    <h1>Find your new cuddle buddy.</h1>
    <p>From pocket-sized kittens to sleepy lap cats, meet the whole plush family.</p>
</section>

<section class="container shop-layout" data-shop aria-label="Shop cat plushies">
    <div class="shop-main">
        <form class="shop-tools" data-shop-filters method="get" action="<?= e(url('shop.php')) ?>" role="search" aria-label="Filter plushies">
            <div class="field">
                <label for="plush-search">Search plushies</label>
                <input type="search" id="plush-search" name="q" value="<?= e($query) ?>"
                       placeholder="Try Mochi or sleepy" maxlength="80">
            </div>
            <div class="field">
                <label for="plush-category">Category</label>
                <select id="plush-category" name="category">
                    <option value="">All cats</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['category_id'] ?>"
                            <?= (int) $category['category_id'] === $categoryId ? ' selected' : '' ?>>
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="plush-sort">Sort by</label>
                <select id="plush-sort" name="sort">
                    <option value="featured">Featured</option>
                    <option value="price-low">Price, low to high</option>
                    <option value="price-high">Price, high to low</option>
                    <option value="name">Name, A to Z</option>
                </select>
            </div>
            <button class="text-button shop-reset" type="reset">Reset filters</button>
            <noscript><button class="button secondary" type="submit">Apply filters</button></noscript>
        </form>

        <p class="shop-results muted" data-shop-results role="status">
            <?= $visibleCount ?> <?= $visibleCount === 1 ? 'plushie' : 'plushies' ?>
        </p>

        <div class="product-grid" data-product-grid>
            <?php foreach ($products as $product): ?>
                <article class="card product-card" data-shop-product
                         data-product-id="<?= (int) $product['product_id'] ?>"
                         data-name="<?= e($product['name']) ?>"
                         data-category="<?= (int) $product['category_id'] ?>"
                         data-price="<?= e((string) $product['price']) ?>"
                         data-stock="<?= (int) $product['stock'] ?>"
                         <?= $matches[$product['product_id']] ? '' : 'hidden' ?>>
                    <img class="product-photo" src="<?= e(url($product['image'])) ?>" alt="<?= e($product['name']) ?> cat plushie"
                         width="512" height="512" loading="lazy" decoding="async">
                    <div class="product-info">
                        <p class="product-category"><?= e($product['category']) ?></p>
                        <h2><?= e($product['name']) ?></h2>
                        <p class="product-description"><?= e($product['description']) ?></p>
                        <div class="product-footer">
                            <p class="product-price"><?= e(price_label($product['price'])) ?></p>
                            <button class="button primary" type="button" data-add-to-cart
                                    aria-label="Add to cart: <?= e($product['name']) ?>"<?= (int) $product['stock'] < 1 ? ' disabled' : '' ?>>
                                <?= (int) $product['stock'] > 0 ? 'Add to cart' : 'Out of stock' ?>
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="panel shop-empty" data-shop-empty<?= $visibleCount > 0 ? ' hidden' : '' ?>>
            <h2>No plushies found</h2>
            <p>Try a different name or choose another category.</p>
        </div>
    </div>

    <aside class="panel cart-panel" id="cart" aria-labelledby="cart-title" data-shop-cart>
        <h2 id="cart-title">Your cart</h2>
        <p class="muted" data-cart-empty>Your cart is waiting for a cuddle buddy.</p>
        <ul class="cart-items" data-cart-items aria-label="Cart items"></ul>
        <div class="cart-total">
            <span>Subtotal</span>
            <strong data-cart-total>Rs. 0.00</strong>
        </div>
        <div class="cart-actions">
            <a class="button primary cart-checkout" href="<?= e(url('checkout.php')) ?>" data-cart-checkout>Checkout</a>
            <button class="text-button" type="button" data-cart-clear hidden>Clear cart</button>
        </div>
        <noscript><p class="muted no-js-note">Enable JavaScript to add plushies and check out.</p></noscript>
    </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
