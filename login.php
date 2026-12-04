<?php
require_once __DIR__ . '/includes/bootstrap.php';

$next = account_destination($_GET['next'] ?? null);
if (current_user() !== null) {
    redirect($next);
}

$title = 'Sign in';
$active = 'account';
require __DIR__ . '/includes/header.php';
?>
<header class="container page-head">
    <p class="eyebrow">Your account</p>
    <h1>Welcome back.</h1>
    <p>Sign in to place an order or check on your plushies.</p>
</header>
<section class="container account-layout section-space">
    <form class="panel form-panel account-form" action="<?= e(url('actions.php')) ?>" method="post" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="login">
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <div class="form-grid">
            <label class="field full"><span>Email address</span><input type="email" name="email" autocomplete="email" required maxlength="254"></label>
            <label class="field full"><span>Password</span><input type="password" name="password" autocomplete="current-password" required maxlength="72"></label>
        </div>
        <button class="button primary" type="submit">Sign in</button>
        <p>New here? <a class="text-link" href="<?= e(url('register.php?next=' . rawurlencode($next))) ?>">Create an account</a>.</p>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
