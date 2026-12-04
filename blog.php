<?php
require_once __DIR__ . '/includes/bootstrap.php';

$active = 'blog';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$isDetail = isset($_GET['id']);
$post = null;

if ($isDetail && $id) {
    $statement = db()->prepare('SELECT post_id, title, description, image, post_date FROM posts WHERE post_id = ?');
    $statement->execute([$id]);
    $post = $statement->fetch();
}

if ($isDetail && !$post) {
    http_response_code(404);
}

$title = $post ? $post['title'] : 'The Journal';
$posts = $isDetail ? [] : db()->query('SELECT post_id, title, description, image, post_date FROM posts ORDER BY post_date DESC, post_id DESC')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<?php if ($isDetail && $post): ?>
    <article class="container journal-detail">
        <a class="text-link" href="<?= e(url('blog.php')) ?>">Back to the Journal</a>
        <header class="page-head">
            <p class="eyebrow"><time datetime="<?= e(date('Y-m-d', strtotime($post['post_date']))) ?>"><?= e(date('j F Y', strtotime($post['post_date']))) ?></time></p>
            <h1><?= e($post['title']) ?></h1>
        </header>
        <img class="journal-detail-photo" src="<?= e(url($post['image'])) ?>" alt="<?= e($post['title']) ?>">
        <div class="journal-body"><?= nl2br(e($post['description'])) ?></div>
    </article>
<?php elseif ($isDetail): ?>
    <section class="container page-head"><h1>Story unavailable</h1><p>Find another read in the Journal.</p><a class="button primary" href="<?= e(url('blog.php')) ?>">Browse the Journal</a></section>
<?php else: ?>
    <header class="container page-head">
        <p class="eyebrow">Mochi &amp; Mittens</p>
        <h1>The Journal</h1>
        <p>Gift ideas, soft corners, and tips for looking after your little cat.</p>
    </header>
    <section class="container journal-grid section-space" aria-label="Journal posts">
        <?php foreach ($posts as $entry): ?>
            <?php
            $time = strtotime($entry['post_date']);
            $detailUrl = url('blog.php?id=' . (int) $entry['post_id']);
            $excerpt = preg_split('/(?<=[.!?])\s+/', trim($entry['description']), 2)[0];
            ?>
            <article class="journal-card">
                <a href="<?= e($detailUrl) ?>" aria-label="<?= e('Read ' . $entry['title']) ?>"><img src="<?= e(url($entry['image'])) ?>" alt="" width="520" height="520" loading="lazy"></a>
                <div>
                    <time datetime="<?= e(date('Y-m-d', $time)) ?>"><?= e(date('j F Y', $time)) ?></time>
                    <h2><a href="<?= e($detailUrl) ?>"><?= e($entry['title']) ?></a></h2>
                    <p><?= e($excerpt) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
