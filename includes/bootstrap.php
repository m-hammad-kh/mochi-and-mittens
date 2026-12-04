<?php
declare(strict_types=1);

require_once __DIR__ . '/db_connect.php';

date_default_timezone_set('Asia/Karachi');

function base_path(): string
{
    $directory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    return rtrim($directory, '/.');
}

function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_name('MOCHI_MITTENS');
    session_set_cookie_params([
        'path' => url(),
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function price_label($price): string
{
    return 'Rs. ' . number_format((float) $price, 2);
}

function order_items_by_order(?int $userId = null): array
{
    $sql = 'SELECT i.order_id, i.quantity, i.price, p.name FROM order_items i
            JOIN products p ON p.product_id = i.product_id';
    $parameters = [];
    if ($userId !== null) {
        // Customer history only reads the signed-in customer's order items.
        $sql .= ' JOIN orders o ON o.order_id = i.order_id WHERE o.user_id = ?';
        $parameters[] = $userId;
    }

    $items = db()->prepare($sql . ' ORDER BY i.item_id');
    $items->execute($parameters);
    $grouped = [];
    foreach ($items as $item) {
        $grouped[$item['order_id']][] = $item;
    }
    return $grouped;
}

function redirect(string $path): void
{
    header('Location: ' . url($path), true, 303);
    exit;
}

function csrf_field(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function csrf_valid($token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function render_flash(): void
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    foreach ($messages as $notice) {
        $error = $notice['type'] === 'error';
        echo '<p class="notice ' . ($error ? 'error' : 'success') . '" role="'
            . ($error ? 'alert' : 'status') . '">' . e($notice['message']) . '</p>';
    }
}

function current_user(): ?array
{
    static $lookedUp = false;
    static $user = null;

    if ($lookedUp || empty($_SESSION['user_id'])) {
        return $user;
    }
    $lookedUp = true;
    $statement = db()->prepare('SELECT user_id, name, email, phone, address, role FROM users WHERE user_id = ?');
    $statement->execute([(int) $_SESSION['user_id']]);
    $record = $statement->fetch();
    $user = $record ?: null;
    return $user;
}

function require_user(string $forPage = 'orders.php'): array
{
    $user = current_user();
    if ($user === null) {
        flash('error', 'Please sign in to continue.');
        redirect('login.php?next=' . rawurlencode($forPage));
    }
    return $user;
}

function require_admin(): array
{
    $user = require_user('admin.php');
    if ($user['role'] !== 'admin') {
        flash('error', 'That page is available to store administrators.');
        redirect('index.php');
    }
    return $user;
}

function account_destination($requested): string
{
    return in_array($requested, ['checkout.php', 'admin.php', 'orders.php'], true)
        ? $requested : 'orders.php';
}

function product_image_options(): array
{
    $photos = glob(__DIR__ . '/../assets/images/*.{webp,jpg,jpeg,png}', GLOB_BRACE) ?: [];
    $paths = array_map(static function (string $file): string {
        return 'assets/images/' . basename($file);
    }, $photos);
    sort($paths);
    return $paths;
}
