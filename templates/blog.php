<?php
    $pageTitle = $title;
?>
<div class="container post-article">
    <a href="<?= base_url() ?>#journal" class="back-link">← Back to Journal</a>

    <article>
        <h1><?= htmlspecialchars($title) ?></h1>

        <?php if ($date): ?>
            <div class="post-date"><?= htmlspecialchars($date) ?></div>
        <?php endif; ?>

        <div class="post-content">
            <?= $blogContent ?>
        </div>
    </article>
