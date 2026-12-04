<?php
require_once __DIR__ . '/includes/bootstrap.php';

$user = require_user('checkout.php');
$_SESSION['checkout_token'] ??= bin2hex(random_bytes(32));
$stockProducts = db()->query('SELECT product_id, name, price, stock FROM products WHERE active = 1 ORDER BY product_id')->fetchAll();
$title = 'Checkout';
$active = 'shop';
require __DIR__ . '/includes/header.php';
?>
<header class="container page-head">
    <p class="eyebrow">Checkout</p>
    <h1>Almost cuddle time.</h1>
    <p>Check your shopping bag and tell us where to send your plushies.</p>
</header>
<section class="container contact-layout section-space">
    <form class="panel form-panel" id="checkout-form" action="<?= e(url('actions.php')) ?>" method="post" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="checkout">
        <input type="hidden" name="checkout_token" value="<?= e($_SESSION['checkout_token']) ?>">
        <input type="hidden" name="cart" id="checkout-cart" value="">
        <h2>Delivery details</h2>
        <p>Ordering as <strong><?= e($user['name']) ?></strong> <span class="muted">(<?= e($user['email']) ?>)</span></p>
        <label class="field">
            <span>Delivery address</span>
            <textarea name="address" autocomplete="street-address" required minlength="5" maxlength="255" rows="4"><?= e($user['address']) ?></textarea>
        </label>
        <p><strong>Cash on delivery.</strong> Pay when your order arrives.</p>
        <button class="button primary" type="submit">Place order</button>
    </form>
    <aside class="panel form-panel" aria-label="Order summary">
        <h2>In your bag</h2>
        <div id="checkout-summary" aria-live="polite"></div>
        <a class="text-link" href="<?= e(url('shop.php#cart')) ?>">Back to your bag</a>
        <noscript><p>Enable JavaScript to review the shopping bag and place your order.</p></noscript>
    </aside>
</section>
<script id="checkout-products" type="application/json"><?= json_encode($stockProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
