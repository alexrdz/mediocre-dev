<?php
    $pageTitle = htmlspecialchars($project['title'] ?? 'Project') . ' — Case Study';
    $externalLink = $project['link'] ?? '#';
?>

<section class="project-case-study container pb-24" style="padding-top: 10rem;">
    <!-- Project Header -->
    <div class="mb-24">
        <a href="<?= BASE_PATH ?>/#projects" class="back-link font-sans text-sm mb-12">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Back to Laboratory
        </a>

        <div class="grid-2 align-end">
            <div>
                <span class="kicker text-muted mb-6 block"><?= htmlspecialchars($project['type'] ?? 'PROJECT') ?></span>
                <h1 class="display-serif mb-6"><?= htmlspecialchars($project['title'] ?? '') ?></h1>
                <p class="text-muted font-light text-balance mb-6" style="font-size: var(--step-1);">
                    <?= htmlspecialchars($project['description'] ?? '') ?>
                </p>

                <?php if (!empty($project['tags']) && is_array($project['tags'])): ?>
                    <div class="project-tags mb-8" style="margin-top: 0;">
                        <?php foreach ($project['tags'] as $tag): ?>
                            <span class="project-tag text-muted"><?= htmlspecialchars($tag) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div style="text-align: right;">
                <a href="<?= htmlspecialchars($externalLink) ?>" target="_blank" rel="noopener noreferrer" class="kicker border-b pb-2 inline-block" style="border-bottom-color: var(--color-text); transition: opacity 0.3s;" onmouseover="this.style.opacity='0.5'" onmouseout="this.style.opacity='1'">
                    View Live Project ↗
                </a>
            </div>
        </div>
    </div>

    <hr style="margin-bottom: 4rem;">

    <!-- Markdown Content Area -->
    <div class="post-content project-content" style="max-inline-size: 56rem; margin-inline: auto;">
        <?= $blogContent ?>
    </div>

    <!-- Footer CTA -->
    <div class="mt-24 text-center pb-12" style="border-top: 1px solid var(--color-border); padding-top: 6rem;">
        <h3 class="font-serif font-light mb-6" style="font-size: var(--step-3);">Interested in more?</h3>
        <a href="<?= BASE_PATH ?>/#projects" class="kicker border-b pb-2 inline-block" style="border-bottom-color: var(--color-text); transition: opacity 0.3s;" onmouseover="this.style.opacity='0.5'" onmouseout="this.style.opacity='1'">
            Explore Other Projects
        </a>
    </div>
</section>
