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
        <h2>Send a message</h2>
        <div class="form-grid">
            <label class="field"><span>Name</span><input type="text" name="name" autocomplete="name" required minlength="2" maxlength="100"></label>
            <label class="field"><span>Email address</span><input type="email" name="email" autocomplete="email" required maxlength="190"></label>
            <label class="field"><span>Phone number</span><input type="tel" name="phone" autocomplete="tel" inputmode="tel" required maxlength="24"></label>
            <label class="field"><span>Subject</span><input type="text" name="subject" required minlength="2" maxlength="150"></label>
            <label class="field full"><span>Message</span><textarea name="message" required minlength="5" maxlength="2000" rows="6"></textarea></label>
        </div>
        <button class="button primary" type="submit">Send message</button>
    </form>
    <aside class="panel contact-details">
        <h2>Where to find us</h2>
        <address>E-9, Islamabad, Pakistan</address>
        <p>Monday to Saturday<br>10:00 am to 6:00 pm</p>
        <iframe class="map" title="Google Map of E-9, Islamabad" src="https://maps.google.com/maps?q=Air%20University%20Islamabad&amp;z=14&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query=Air+University+Islamabad" target="_blank" rel="noopener noreferrer">Open in Google Maps</a>
    </aside>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
