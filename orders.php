<?php
require_once __DIR__ . '/includes/bootstrap.php';

$user = require_user('orders.php');
$statement = db()->prepare('SELECT order_id, order_date, total_amount, address, status FROM orders WHERE user_id = ? ORDER BY order_id DESC');
$statement->execute([$user['user_id']]);
$orders = $statement->fetchAll();
$lines = db()->prepare(
    'SELECT i.order_id, i.quantity, i.price, p.name FROM order_items i
     JOIN orders o ON o.order_id = i.order_id JOIN products p ON p.product_id = i.product_id
     WHERE o.user_id = ? ORDER BY i.item_id'
);
$lines->execute([$user['user_id']]);
$linesByOrder = [];
foreach ($lines as $line) {
    $linesByOrder[$line['order_id']][] = $line;
}
$clearCart = !empty($_SESSION['clear_cart']);
unset($_SESSION['clear_cart']);

$title = 'My orders';
$active = 'account';
require __DIR__ . '/includes/header.php';
?>
<?php if ($clearCart): ?><span data-clear-cart hidden></span><?php endif; ?>
<header class="container page-head">
    <p class="eyebrow">Your account</p>
    <h1>My orders.</h1>
    <p>Signed in as <?= e($user['name']) ?>.</p>
</header>
<section class="container section-space orders-list">
    <?php if (!$orders): ?>
        <div class="panel form-panel">
            <h2>Nothing in your order history yet.</h2>
            <p>Your orders will show up here once you check out.</p>
            <a class="button primary" href="<?= e(url('shop.php')) ?>">Meet the plushies</a>
        </div>
    <?php endif; ?>
    <?php foreach ($orders as $order): ?>
        <details class="panel order-panel">
            <summary>
                <strong>Order #<?= e($order['order_id']) ?></strong>
                <span><?= e(date('j M Y', strtotime($order['order_date']))) ?></span>
                <span><?= e($order['status']) ?></span>
                <strong><?= e(price_label($order['total_amount'])) ?></strong>
            </summary>
            <p class="muted">Cash on delivery</p>
            <p><?= nl2br(e($order['address'])) ?></p>
            <ul>
                <?php foreach ($linesByOrder[$order['order_id']] ?? [] as $line): ?>
                    <li><?= e($line['quantity']) ?> &times; <?= e($line['name']) ?> <span class="muted">(<?= e(price_label($line['price'])) ?> each)</span></li>
                <?php endforeach; ?>
            </ul>
        </details>
    <?php endforeach; ?>
    <form action="<?= e(url('actions.php')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="logout">
        <button type="submit" class="button secondary">Sign out</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
