<?php
require_once __DIR__ . '/includes/bootstrap.php';

$title = 'About us';
$active = 'about';
// Update the names and image filenames after the team assigns roles.
$team = [
    ['Member 1', 'Project Lead & DevOps', 'mochi.webp'],
    ['Member 2', 'UI/UX Designer', 'taro.webp'],
    ['Member 3', 'Front-end Developer', 'mittens.webp'],
    ['Member 4', 'JavaScript Developer', 'cinnamon.webp'],
    ['Member 5', 'Back-end Developer', 'nori.webp'],
    ['Member 6', 'Database Administrator', 'pebble.webp'],
    ['Member 7', 'Content & QA Lead', 'cloud.webp'],
];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/about-story.html';
?>
<section class="container section-space" aria-labelledby="team-title">
    <div class="section-heading"><div><h2 id="team-title">Our team</h2><p>Seven roles behind the shop. Member names and photos will be added after the group finalizes assignments.</p></div></div>
    <div class="team-grid">
        <?php foreach ($team as [$name, $role, $photo]): ?>
            <article class="team-card">
                <img src="<?= e(url('assets/images/' . $photo)) ?>" alt="Temporary cat plush avatar" width="112" height="112" loading="lazy">
                <div><h3><?= e($name) ?></h3><p><?= e($role) ?></p></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
