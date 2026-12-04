<?php
require_once __DIR__ . '/bootstrap.php';

$title = $title ?? 'Mochi & Mittens';
$active = $active ?? '';
$user = current_user();
$links = [
    'home' => ['Home', 'index.php'],
    'shop' => ['Shop', 'shop.php'],
    'about' => ['About', 'about.php'],
    'blog' => ['Journal', 'blog.php'],
    'contact' => ['Contact', 'contact.php'],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff8f4">
    <meta name="description" content="Mochi &amp; Mittens is a little shop for soft cat plushies, from pocket kittens to sleepy pillows.">
    <title><?= e($title === 'Mochi & Mittens' ? 'Mochi & Mittens | Cat plushies' : $title . ' | Mochi & Mittens') ?></title>
    <link rel="icon" href="<?= e(url('assets/images/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <script src="<?= e(url('assets/js/site.js')) ?>" defer></script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="<?= e(url('index.php')) ?>">
                <span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 32 32" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5.5 14.5 5 6.8l7 4a15 15 0 0 1 8 0l7-4-.5 7.7a8.2 8.2 0 0 1 1 3.9c0 5.1-5 8.4-11.5 8.4s-11.5-3.3-11.5-8.4a8.2 8.2 0 0 1 1-3.9Z"/><path d="M11.4 17.8v1.1m9.2-1.1v1.1M14.5 21q1.5 2 3 0m-11 1-3 .65m22-.65 3 .65"/></svg></span>
                <span>Mochi <em>&amp;</em> Mittens</span>
            </a>
            <nav class="main-nav" id="main-nav" aria-label="Main navigation">
                <?php foreach ($links as $key => [$label, $path]): ?>
                    <a href="<?= e(url($path)) ?>"<?= $active === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                <?php endforeach; ?>
                <?php if ($user): ?>
                    <a class="mobile-account" href="<?= e(url($user['role'] === 'admin' ? 'admin.php' : 'orders.php')) ?>"><?= $user['role'] === 'admin' ? 'Admin' : 'My orders' ?></a>
                <?php else: ?>
                    <a class="mobile-account" href="<?= e(url('login.php')) ?>">Sign in</a>
                <?php endif; ?>
            </nav>
            <div class="header-actions">
                <a class="account-link" href="<?= e(url($user ? ($user['role'] === 'admin' ? 'admin.php' : 'orders.php') : 'login.php')) ?>">
                    <?= $user ? ($user['role'] === 'admin' ? 'Admin' : 'My orders') : 'Sign in' ?>
                </a>
                <a class="bag-link" href="<?= e(url('shop.php#cart')) ?>">
                    <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h14l1 12H4zM9 10V6a3 3 0 0 1 6 0v4"/></svg>
                    <span>Cart</span><span data-cart-count>0</span>
                </a>
                <button class="menu-toggle" type="button" data-menu-toggle aria-controls="main-nav" aria-expanded="false" aria-label="Toggle menu">
                    <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
    </header>
    <div class="sr-only" data-cart-status role="status"></div>
    <main id="main">
        <?php render_flash(); ?>
