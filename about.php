<?php
require_once __DIR__ . '/includes/bootstrap.php';

$title = 'About us';
$active = 'about';
$team = require __DIR__ . '/includes/team.php';
require __DIR__ . '/includes/header.php';
?>
<header class="container page-head">
    <p class="eyebrow">About us</p>
    <h1>A shop for soft friends.</h1>
    <p>From the tiniest desk companion to a cat you can use as a pillow.</p>
</header>
<section class="container about-story section-space" aria-labelledby="story-title">
    <img src="<?= e(url('assets/images/shelf.webp')) ?>" alt="Three cat plushies on a cream shelf" width="520" height="520">
    <div>
        <h2 id="story-title">How it started</h2>
        <p>Mochi &amp; Mittens began with a shelf full of little cat plushies. The smallest made a good desk companion, the roundest was always being borrowed, and the sleepy one ended up on a pillow. That shelf became our three collections.</p>
        <p>We name each cat for its personality. Mochi is soft and round, Cinnamon is a warm tabby, and Cloud always looks like it has had exactly the right amount of sleep.</p>
    </div>
</section>
<section class="container purpose-grid section-space" aria-label="Our mission and vision">
    <article class="panel"><h2>Our mission</h2><p>Make it easy to find a cat plush that suits the person, the room, or the occasion. Give shoppers clear names, prices, and photos so choosing is part of the fun.</p></article>
    <article class="panel"><h2>Our vision</h2><p>Grow a little shop known for distinctive cat designs, practical gift ideas, and plushies that become part of someone’s daily routine.</p></article>
</section>
<section class="container section-space" aria-labelledby="team-title">
    <div class="section-heading"><div><h2 id="team-title">Our team</h2><p>Seven roles behind the shop. Member names and photos will be added after the group finalizes assignments.</p></div></div>
    <div class="team-grid">
        <?php foreach ($team as $member): ?>
            <article class="team-card">
                <img src="<?= e(url($member['image'])) ?>" alt="<?= e($member['alt']) ?>" width="112" height="112" loading="lazy">
                <div><h3><?= e($member['name']) ?></h3><p><?= e($member['role']) ?></p></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
