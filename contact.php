<?php
require_once __DIR__ . '/includes/bootstrap.php';

$title = 'Contact us';
$active = 'contact';
require __DIR__ . '/includes/header.php';
?>
<header class="container page-head">
    <p class="eyebrow">Contact</p>
    <h1>Say hello.</h1>
    <p>Ask about a plush, a gift, or an order. If you have an order number, include it in your message.</p>
</header>
<section class="container contact-layout section-space">
    <form class="panel form-panel" action="<?= e(url('actions.php')) ?>" method="post" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="contact">
        <?php require __DIR__ . '/contact-fields.html'; ?>
    </form>
    <?php require __DIR__ . '/contact-location.html'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
