<?php
    $pageTitle = 'Journal Archive — Alex.dev';
?>

<section class="section-pad container mt-20">
    <div class="index-header mb-24">
        <h2 class="index-title font-serif font-light">Archive</h2>
        <span class="index-meta font-mono text-muted uppercase">Vol. <?= htmlspecialchars($currentMonth) ?> / <?= htmlspecialchars($currentYear) ?></span>
    </div>

    <div class="border-t">
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <?php
                    $postTime = strtotime($post['date'] ?? 'now');
                    $month = strtoupper(date('M', $postTime));
                    $day = date('d', $postTime);
                    $year = date('Y', $postTime);
                ?>
                <a href="<?= BASE_PATH ?>/blog/<?= htmlspecialchars($post['slug']) ?>" class="entry-row">
                    <div class="entry-date">
                        <div class="date-block">
                            <span class="date-month"><?= htmlspecialchars($month) ?></span>
                            <div class="date-number"><?= htmlspecialchars($day) ?></div>
                            <span class="date-year"><?= htmlspecialchars($year) ?></span>
                        </div>
                    </div>
                    <div class="entry-content">
                        <span class="kicker mb-4 text-xs block">Article</span>
                        <h3 class="entry-title font-light">
                            <?= htmlspecialchars($post['title']) ?>
                        </h3>
                        <p class="text-muted text-sm entry-excerpt">
                            <?= htmlspecialchars($post['excerpt'] ?? '') ?>
                        </p>
                    </div>
                    <div class="entry-action">
                        <span class="entry-action-text">Read</span>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="py-24 text-center">
                <p class="text-muted font-serif italic mb-6">No journal entries published during this period.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination Controls -->
    <div class="mt-20 flex justify-between items-center pt-8">
        <a href="<?= BASE_PATH ?>/archive?m=<?= htmlspecialchars($prevMonth) ?>&y=<?= htmlspecialchars($prevYear) ?>" class="kicker pagination-link">
            &larr; <?= date('F Y', mktime(0, 0, 0, $prevMonth, 1, $prevYear)) ?>
        </a>

        <?php if (!empty($showNext)): ?>
        <a href="<?= BASE_PATH ?>/archive?m=<?= htmlspecialchars($nextMonth) ?>&y=<?= htmlspecialchars($nextYear) ?>" class="kicker pagination-link">
            <?= date('F Y', mktime(0, 0, 0, $nextMonth, 1, $nextYear)) ?> &rarr;
        </a>
        <?php endif; ?>
    </div>

    <div class="mt-20 text-center">
        <a href="<?= BASE_PATH ?>/" class="back-link font-sans text-sm">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Return Home
        </a>
    </div>
</section>
