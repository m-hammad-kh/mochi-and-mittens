<?php
require_once __DIR__ . '/includes/bootstrap.php';

require_admin();
$connection = db();
$products = $connection->query(
    'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.category_id = p.category_id
     WHERE p.active = 1 ORDER BY p.product_id'
)->fetchAll();
$categories = $connection->query('SELECT category_id, name FROM categories ORDER BY name')->fetchAll();
$photos = product_image_options();
$editing = null;
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
foreach ($products as $product) {
    if ((int) $product['product_id'] === $editId) {
        $editing = $product;
        break;
    }
}
$orders = $connection->query(
    'SELECT o.order_id, o.order_date, o.total_amount, o.address, o.status, u.name, u.email
     FROM orders o JOIN users u ON u.user_id = o.user_id ORDER BY o.order_id DESC'
)->fetchAll();
$linesByOrder = [];
foreach ($connection->query(
    'SELECT i.order_id, i.quantity, i.price, p.name FROM order_items i
     JOIN products p ON p.product_id = i.product_id ORDER BY i.item_id'
) as $line) {
    $linesByOrder[$line['order_id']][] = $line;
}
$messages = $connection->query('SELECT * FROM messages ORDER BY message_id DESC')->fetchAll();

$title = 'Store admin';
$active = 'admin';
require __DIR__ . '/includes/header.php';
?>
<header class="container page-head">
    <p class="eyebrow">Store admin</p>
    <h1>Shop management.</h1>
    <nav class="admin-nav" aria-label="Admin sections">
        <a class="button secondary" href="#products">Products</a>
        <a class="button secondary" href="#orders">Orders</a>
        <a class="button secondary" href="#messages">Messages</a>
    </nav>
</header>
<section class="container section-space admin-section" id="products">
    <h2>Products</h2>
    <div class="panel table-scroll">
        <table class="admin-table">
            <thead><tr><th scope="col">Name</th><th scope="col">Category</th><th scope="col">Price</th><th scope="col">Stock</th><th scope="col">Featured</th><th scope="col">Actions</th></tr></thead>
            <tbody>
                <?php if (!$products): ?><tr><td colspan="6">Your catalog is empty.</td></tr><?php endif; ?>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <th scope="row"><?= e($product['name']) ?></th>
                        <td><?= e($product['category_name']) ?></td>
                        <td><?= e(price_label($product['price'])) ?></td>
                        <td><?= e($product['stock']) ?></td>
                        <td><?= $product['featured'] ? 'Yes' : 'No' ?></td>
                        <td>
                            <a class="text-link" href="<?= e(url('admin.php?edit=' . $product['product_id'] . '#product-editor')) ?>">Edit</a>
                            <details class="delete-product">
                                <summary>Delete</summary>
                                <form action="<?= e(url('actions.php')) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="product_delete">
                                    <input type="hidden" name="product_id" value="<?= e($product['product_id']) ?>">
                                    <button class="button secondary" type="submit" aria-label="Delete <?= e($product['name']) ?>">Confirm delete</button>
                                </form>
                            </details>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <form class="panel form-panel product-editor" id="product-editor" action="<?= e(url('actions.php')) ?>" method="post" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="product_save">
        <input type="hidden" name="product_id" value="<?= e($editing['product_id'] ?? '') ?>">
        <h2><?= $editing ? 'Edit ' . e($editing['name']) : 'Add a product' ?></h2>
        <div class="form-grid">
            <label class="field"><span>Name</span><input type="text" name="name" required minlength="2" maxlength="100" value="<?= e($editing['name'] ?? '') ?>"></label>
            <label class="field"><span>Category</span><select name="category_id" required>
                <option value="">Choose a category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['category_id']) ?>"<?= (string) ($editing['category_id'] ?? '') === (string) $category['category_id'] ? ' selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select></label>
            <label class="field"><span>Price (PKR)</span><input type="number" name="price" required min="0.01" max="99999999.99" step="0.01" value="<?= e($editing['price'] ?? '') ?>"></label>
            <label class="field"><span>Stock</span><input type="number" name="stock" required min="0" max="9999" step="1" value="<?= e($editing['stock'] ?? '') ?>"></label>
            <label class="field full"><span>Product image</span><select name="image" required>
                <option value="">Choose a file from assets/images</option>
                <?php foreach ($photos as $image): ?>
                    <option value="<?= e($image) ?>"<?= ($editing['image'] ?? '') === $image ? ' selected' : '' ?>><?= e(basename($image)) ?></option>
                <?php endforeach; ?>
            </select></label>
            <label class="field full"><span>Description</span><textarea name="description" required minlength="10" maxlength="3000" rows="4"><?= e($editing['description'] ?? '') ?></textarea></label>
        </div>
        <label class="check-field"><input type="checkbox" name="featured" value="1"<?= !empty($editing['featured']) ? ' checked' : '' ?>> Feature on the home page</label>
        <div class="admin-nav">
            <button class="button primary" type="submit"><?= $editing ? 'Save changes' : 'Add product' ?></button>
            <?php if ($editing): ?><a class="button secondary" href="<?= e(url('admin.php#product-editor')) ?>">Cancel edit</a><?php endif; ?>
        </div>
    </form>
</section>
<section class="container section-space admin-section orders-list" id="orders">
    <h2>Orders</h2>
    <?php if (!$orders): ?><p class="panel form-panel">No orders have been placed yet.</p><?php endif; ?>
    <?php foreach ($orders as $order): ?>
        <details class="panel order-panel">
            <summary>
                <strong>Order #<?= e($order['order_id']) ?></strong>
                <span><?= e(date('j M Y', strtotime($order['order_date']))) ?></span>
                <span><?= e($order['status']) ?></span>
                <strong><?= e(price_label($order['total_amount'])) ?></strong>
            </summary>
            <p><strong><?= e($order['name']) ?></strong> <span class="muted">(<?= e($order['email']) ?>)</span></p>
            <p><?= nl2br(e($order['address'])) ?></p>
            <ul>
                <?php foreach ($linesByOrder[$order['order_id']] ?? [] as $line): ?>
                    <li><?= e($line['quantity']) ?> &times; <?= e($line['name']) ?> <span class="muted">(<?= e(price_label($line['price'])) ?> each)</span></li>
                <?php endforeach; ?>
            </ul>
        </details>
    <?php endforeach; ?>
</section>
<section class="container section-space admin-section orders-list" id="messages">
    <h2>Messages</h2>
    <?php if (!$messages): ?><p class="panel form-panel">Your inbox is empty.</p><?php endif; ?>
    <?php foreach ($messages as $message): ?>
        <details class="panel order-panel">
            <summary>
                <strong><?= e($message['subject']) ?></strong>
                <span><?= e($message['name']) ?></span>
                <span><?= e(date('j M Y', strtotime($message['sent_at']))) ?></span>
            </summary>
            <p class="muted"><?= e($message['email']) ?> · <?= e($message['phone']) ?></p>
            <p><?= nl2br(e($message['message'])) ?></p>
        </details>
    <?php endforeach; ?>
    <form action="<?= e(url('actions.php')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="logout">
        <button class="button secondary" type="submit">Sign out</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
