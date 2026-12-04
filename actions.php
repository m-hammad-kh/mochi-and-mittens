<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

function input(string $name): string
{
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
}

function field_value(string $name, string $label, int $maximum, int $minimum = 1): string
{
    $value = input($name);
    if (strlen($value) < $minimum || strlen($value) > $maximum) {
        throw new DomainException("Enter $label between $minimum and $maximum characters.");
    }
    return $value;
}

function email_value(): string
{
    $value = strtolower(input('email'));
    if (strlen($value) > 254 || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
        throw new DomainException('Enter a valid email address.');
    }
    return $value;
}

function phone_value(): string
{
    $phone = input('phone');
    $digits = preg_replace('/\D/', '', $phone);
    if (strlen($phone) > 24 || !preg_match('/^[+0-9() .-]+$/', $phone)
        || strlen($digits) < 7 || strlen($digits) > 15) {
        throw new DomainException('Enter a phone number with 7 to 15 digits.');
    }
    return $phone;
}

function id_value(string $field): int
{
    $id = filter_var(input($field), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
    if ($id === false) {
        throw new DomainException('Choose a valid item.');
    }
    return (int) $id;
}

function password_value(): string
{
    // Spaces can be an intentional part of a password.
    return is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
}

function sign_in(int $userId): void
{
    session_regenerate_id(true);
    unset($_SESSION['csrf']);
    $_SESSION['user_id'] = $userId;
}

function handle_register(): string
{
    $name = field_value('name', 'a name', 100, 2);
    $email = email_value();
    $phone = phone_value();
    $address = field_value('address', 'an address', 255, 5);
    $password = password_value();
    if (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        throw new DomainException('Choose a password from 8 to 72 characters.');
    }
    if ($password !== ($_POST['password_confirmation'] ?? null)) {
        throw new DomainException('The passwords do not match.');
    }

    $connection = db();
    $statement = $connection->prepare('INSERT INTO users (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)');
    try {
        $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $address]);
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            throw new DomainException('That email address already has an account. Try signing in.');
        }
        throw $error;
    }
    sign_in((int) $connection->lastInsertId());
    flash('success', 'Your account is ready. Welcome to Mochi & Mittens!');
    return account_destination(input('next'));
}

function handle_login(): string
{
    $email = email_value();
    $password = password_value();
    $statement = db()->prepare('SELECT user_id, password, role FROM users WHERE email = ?');
    $statement->execute([$email]);
    $account = $statement->fetch();
    if (!$account || $password === '' || strlen($password) > 72 || !password_verify($password, $account['password'])) {
        throw new DomainException('The email or password is incorrect.');
    }
    sign_in((int) $account['user_id']);
    flash('success', 'You’re signed in.');
    return $account['role'] === 'admin' && input('next') !== 'checkout.php'
        ? 'admin.php' : account_destination(input('next'));
}

function handle_logout(): string
{
    // Remove personal session data and rotate the session ID.
    $_SESSION = [];
    session_regenerate_id(true);
    flash('success', 'You’re signed out.');
    return 'index.php';
}

function handle_contact(): string
{
    $values = [
        field_value('name', 'a name', 100, 2),
        email_value(),
        phone_value(),
        field_value('subject', 'a subject', 150, 2),
        field_value('message', 'a message', 2000, 5),
    ];
    $statement = db()->prepare('INSERT INTO messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
    $statement->execute($values);
    flash('success', 'Thanks for writing! We received your message.');
    return 'contact.php';
}

function read_cart(): array
{
    $raw = input('cart');
    if ($raw === '' || strlen($raw) > 4096) {
        throw new DomainException('Add a plushie to your bag before checkout.');
    }
    try {
        $cart = json_decode($raw, true, 8, JSON_THROW_ON_ERROR);
    } catch (JsonException $error) {
        throw new DomainException('The shopping bag could not be read.');
    }
    if (!is_array($cart) || !$cart || count($cart) > 100) {
        throw new DomainException('Add a plushie to your bag before checkout.');
    }
    foreach ($cart as $productId => $quantity) {
        if (!is_int($productId) || $productId < 1 || $productId > 4294967295
            || !is_int($quantity) || $quantity < 1 || $quantity > 99) {
            throw new DomainException('Your bag has an invalid product or quantity.');
        }
    }
    ksort($cart);
    return $cart;
}

function handle_checkout(): string
{
    $user = require_user('checkout.php');
    $token = $_SESSION['checkout_token'] ?? '';
    if ($token === '' || !hash_equals($token, input('checkout_token'))) {
        throw new DomainException('Review your bag again before placing the order.');
    }
    $address = field_value('address', 'a delivery address', 255, 5);
    $cart = read_cart();
    $connection = db();
    $connection->beginTransaction();
    try {
        // Lock the products for the duration of the order so stock cannot be sold twice.
        $placeholders = implode(', ', array_fill(0, count($cart), '?'));
        $products = $connection->prepare(
            "SELECT product_id, name, price, stock FROM products WHERE active = 1
             AND product_id IN ($placeholders) ORDER BY product_id FOR UPDATE"
        );
        $products->execute(array_keys($cart));
        $available = $products->fetchAll();
        if (count($available) !== count($cart)) {
            throw new DomainException('A plushie in your bag is no longer available. Update your bag and try again.');
        }
        $totalMinorUnits = 0;
        foreach ($available as $product) {
            $quantity = $cart[$product['product_id']];
            if ($quantity > $product['stock']) {
                throw new DomainException($product['name'] . ' has fewer plushies in stock now. Update your bag and try again.');
            }
            $totalMinorUnits += (int) round((float) $product['price'] * 100) * $quantity;
        }
        if ($totalMinorUnits > 999999999999) {
            throw new DomainException('The order exceeds the maximum order total.');
        }
        $amount = number_format($totalMinorUnits / 100, 2, '.', '');
        $order = $connection->prepare('INSERT INTO orders (user_id, total_amount, address) VALUES (?, ?, ?)');
        $order->execute([$user['user_id'], $amount, $address]);
        $orderId = (int) $connection->lastInsertId();
        $item = $connection->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
        $stock = $connection->prepare('UPDATE products SET stock = stock - ? WHERE product_id = ?');
        foreach ($available as $product) {
            $quantity = $cart[$product['product_id']];
            $item->execute([$orderId, $product['product_id'], $quantity, $product['price']]);
            $stock->execute([$quantity, $product['product_id']]);
        }
        $connection->commit();
    } catch (Throwable $error) {
        $connection->rollBack();
        throw $error;
    }
    // A second submission of the same checkout must not create another order.
    unset($_SESSION['checkout_token']);
    $_SESSION['clear_cart'] = true;
    flash('success', "Order #$orderId was placed successfully.");
    return 'orders.php';
}

function handle_product_save(): string
{
    require_admin();
    $productId = input('product_id') === '' ? null : id_value('product_id');
    $name = field_value('name', 'a product name', 100, 2);
    $description = field_value('description', 'a description', 3000, 10);
    $price = input('price');
    $stock = filter_var(input('stock'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 9999]]);
    $category = id_value('category_id');
    $image = input('image');
    $featured = input('featured') === '1' ? 1 : 0;
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $price) || (float) $price <= 0 || $stock === false) {
        throw new DomainException('Enter a positive price with at most two decimals and a stock count from 0 to 9999.');
    }
    if (!in_array($image, product_image_options(), true)) {
        throw new DomainException('Choose an image from the local store assets.');
    }
    $categoryExists = db()->prepare('SELECT category_id FROM categories WHERE category_id = ?');
    $categoryExists->execute([$category]);
    if (!$categoryExists->fetchColumn()) {
        throw new DomainException('Choose an existing category.');
    }

    $values = [$name, $description, $price, $stock, $image, $category, $featured];
    if ($productId !== null) {
        $statement = db()->prepare(
            'UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image = ?, category_id = ?, featured = ?
             WHERE product_id = ? AND active = 1'
        );
        $statement->execute(array_merge($values, [$productId]));
        if ($statement->rowCount() === 0) {
            $exists = db()->prepare('SELECT product_id FROM products WHERE product_id = ? AND active = 1');
            $exists->execute([$productId]);
            if (!$exists->fetchColumn()) {
                throw new DomainException('This product is no longer in the catalog.');
            }
        }
        flash('success', 'Product changes saved.');
    } else {
        $statement = db()->prepare(
            'INSERT INTO products (name, description, price, stock, image, category_id, featured) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute($values);
        flash('success', 'New product added to the shop.');
    }
    return 'admin.php#products';
}

function handle_product_delete(): string
{
    require_admin();
    $id = id_value('product_id');
    $connection = db();
    $connection->beginTransaction();
    try {
        $product = $connection->prepare('SELECT product_id FROM products WHERE product_id = ? AND active = 1 FOR UPDATE');
        $product->execute([$id]);
        if (!$product->fetchColumn()) {
            throw new DomainException('This product is no longer in the catalog.');
        }
        $references = $connection->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = ?');
        $references->execute([$id]);
        $archived = (int) $references->fetchColumn() > 0;
        // Keep a referenced product for order history. It disappears from the shop.
        $statement = $connection->prepare($archived
            ? 'UPDATE products SET active = 0, featured = 0 WHERE product_id = ?'
            : 'DELETE FROM products WHERE product_id = ?');
        $statement->execute([$id]);
        $connection->commit();
    } catch (Throwable $error) {
        $connection->rollBack();
        throw $error;
    }
    flash('success', $archived ? 'Product archived. Existing orders keep their item history.' : 'Product deleted.');
    return 'admin.php#products';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$handlers = [
    'register' => ['handle_register', 'register.php'],
    'login' => ['handle_login', 'login.php'],
    'logout' => ['handle_logout', 'index.php'],
    'contact' => ['handle_contact', 'contact.php'],
    'checkout' => ['handle_checkout', 'checkout.php'],
    'product_save' => ['handle_product_save', 'admin.php'],
    'product_delete' => ['handle_product_delete', 'admin.php'],
];
$action = input('action');
if (!isset($handlers[$action])) {
    flash('error', 'This action is unavailable.');
    redirect('index.php');
}
[$handler, $backPage] = $handlers[$action];
if (in_array($action, ['login', 'register'], true)) {
    $backPage .= '?next=' . rawurlencode(account_destination(input('next')));
}
if ($action === 'product_save' && preg_match('/^[1-9]\d{0,9}$/', input('product_id'))) {
    $backPage .= '?edit=' . input('product_id') . '#product-editor';
}
if (!csrf_valid($_POST['csrf'] ?? null)) {
    flash('error', 'That form has expired. Try submitting it again.');
    redirect($backPage);
}
try {
    redirect($handler());
} catch (DomainException $error) {
    flash('error', $error->getMessage());
} catch (Throwable $error) {
    error_log('Mochi & Mittens: ' . $error->getMessage());
    flash('error', 'We couldn’t complete that request. Please try again in a moment.');
}
redirect($backPage);
