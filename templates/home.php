<?php
    $pageTitle = 'Alex.dev — Editorial Journal';
?>
<!-- Hero Section -->
<section class="hero container">
    <div class="hero-content">
        <span class="kicker hero-kicker block">The Mediocre Dev</span>
        <h1 class="display-serif mb-10">A seasoned Web dev starting over exploring ai-assisted and agentic engineering.</h1>
        <div class="grid-2">
            <p class="text-muted font-light text-balance">
                I've been building websites for over 10 years. Now I'm exploring the world of ai-assisted and agentic engineering. I'm not an expert, but I'm learning, and I'm documenting my journey here.
            </p>
        </div>
    </div>
</section>

<hr class="container hr-constrained">

<!-- Archival Journal Listing -->
<section id="journal" class="section-pad container">
    <div class="index-header mb-24">
        <h2 class="index-title font-serif font-light">The Journal Index</h2>
        <span class="index-meta font-mono text-muted uppercase">Vol. <?= date('m') ?> / <?= date('Y') ?></span>
    </div>

    <div class="border-t">
        <?php
            $currentMonth = date('m');
            $currentYear = date('Y');
            $filteredPosts = array_filter($posts ?? [], function($post) use ($currentMonth, $currentYear) {
                $time = strtotime($post['date'] ?? 'now');
                return date('m', $time) === $currentMonth && date('Y', $time) === $currentYear;
            });
        ?>
        <?php if (!empty($filteredPosts)): ?>
            <?php foreach ($filteredPosts as $post): ?>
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
            <p class="py-12 text-center text-muted"><?= empty($posts) ? 'No posts yet. Create a markdown file in the <code>/blog</code> directory to get started!' : 'No posts for this month.' ?></p>
        <?php endif; ?>
    </div>

    <?php if (!empty($posts) && count($posts) > 0): ?>
    <div class="mt-20 flex justify-center">
        <a href="<?= BASE_PATH ?>/archive" class="kicker border-b pb-2 link-hover-fade">View Complete Archive (<?= count($posts) ?>)</a>
    </div>
    <?php endif; ?>
</section>

<!-- Projects: Dark Mode Catalog -->
<section id="projects" class="projects section-pad">
    <div class="container">
        <div class="projects-header">
            <div>
                <span class="kicker text-muted mb-6 block">Selected Projects</span>
                <h2 class="font-serif projects-title font-light m-0">Laboratory Work</h2>
            </div>
            <p class="text-muted text-sm font-serif">A collection of projects and experimental prototypes.</p>
        </div>

        <div class="projects-grid">
            <?php if (!empty($projects)): ?>
              <?php $idx=1; ?>
                <?php foreach ($projects as $project): ?>
                    <?php
                        // If no slug, fallback to hash
                        $slug = !empty($project['slug']) ? $project['slug'] : '';
                        $cardTag = !empty($slug) ? 'a' : 'div';
                        $hrefAttr = $cardTag === 'a' ? 'href="' . BASE_PATH . '/project/'.htmlspecialchars($slug).'"' : '';
                    ?>
                    <<?= $cardTag ?>
                      <?= $hrefAttr ?> class="project-card">
                        <div class="project-card-header">
                            <span class="font-mono text-muted text-xs">0<?= htmlspecialchars($idx < 10 ? '0' . $idx : $idx) ?> / <?= htmlspecialchars($project['type'] ?? 'PROJECT') ?></span>
                            <?php if ($cardTag === 'a'): ?>
                                <span class="project-card-arrow">↗</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="font-serif project-card-title"><?= htmlspecialchars($project['title'] ?? '') ?></h3>
                        <p class="text-muted text-sm project-card-desc"><?= htmlspecialchars($project['description'] ?? '') ?></p>
                        <?php if (!empty($project['tags']) && is_array($project['tags'])): ?>
                            <div class="project-tags">
                                <?php foreach ($project['tags'] as $tag): ?>
                                    <span class="project-tag text-white"><?= htmlspecialchars($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </<?= $cardTag ?>>
                    <?php $idx++; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="project-card col-span-full text-center">
                    <p class="text-muted font-serif py-12">No projects found. Add tests to <code>api-data/projects.json</code></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
