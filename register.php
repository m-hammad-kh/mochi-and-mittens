<?php
require_once __DIR__ . '/includes/bootstrap.php';

$next = account_destination($_GET['next'] ?? null);
if (current_user() !== null) {
    redirect($next);
}

$title = 'Create an account';
$active = 'account';
require __DIR__ . '/includes/header.php';
?>
<header class="container page-head">
    <p class="eyebrow">Your account</p>
    <h1>Join the cat club.</h1>
    <p>Create an account to check out and keep track of orders.</p>
</header>
<section class="container account-layout section-space">
    <form class="panel form-panel account-form" action="<?= e(url('actions.php')) ?>" method="post" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="register">
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <div class="form-grid">
            <label class="field"><span>Full name</span><input type="text" name="name" autocomplete="name" required minlength="2" maxlength="100"></label>
            <label class="field"><span>Email address</span><input type="email" name="email" autocomplete="email" required maxlength="254"></label>
            <label class="field"><span>Phone number</span><input type="tel" name="phone" inputmode="tel" autocomplete="tel" required maxlength="24"></label>
            <label class="field"><span>Delivery address</span><input type="text" name="address" autocomplete="street-address" required minlength="5" maxlength="255"></label>
            <label class="field"><span>Password</span><input type="password" name="password" autocomplete="new-password" required minlength="8" maxlength="72" aria-describedby="password-hint"></label>
            <label class="field"><span>Confirm password</span><input type="password" name="password_confirmation" autocomplete="new-password" required minlength="8" maxlength="72"></label>
        </div>
        <p class="muted" id="password-hint">Use at least 8 characters.</p>
        <button class="button primary" type="submit">Create account</button>
        <p>Already registered? <a class="text-link" href="<?= e(url('login.php?next=' . rawurlencode($next))) ?>">Sign in</a>.</p>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
