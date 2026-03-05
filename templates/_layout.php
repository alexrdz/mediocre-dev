<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'AlexRdz.me — Editorial Journal') ?></title>

    <!-- View Transitions Meta -->
    <meta name="view-transition" content="same-origin" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Prism CSS (Tomorrow Night theme) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/style.css">
</head>
<body class="<?= htmlspecialchars($bodyClass ?? '') ?>">
    <!-- Fixed Header -->
    <header class="site-header container">
        <nav class="site-nav">
            <a href="<?= BASE_PATH ?>/" class="nav-logo">AlexRdz.</a>
            <div class="nav-links">
                <a href="<?= BASE_PATH ?>/#writing" class="kicker">Journal</a>
                <a href="<?= BASE_PATH ?>/#projects" class="kicker">Lab Work</a>
            </div>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="grid-2">
                <div>
                    <h4 class="kicker mb-8">Navigation</h4>
                    <div class="footer-nav">
                        <a href="<?= BASE_PATH ?>/#writing">Journal</a>
                        <a href="<?= BASE_PATH ?>/#projects">Laboratory</a>
                        <a href="<?= BASE_PATH ?>/">About</a>
                    </div>
                </div>
                <div class="flex-col justify-between h-full">
                    <div>
                        <h4 class="kicker mb-8">Network</h4>
                        <div class="network-grid">
                            <!-- <a href="#" class="text-sm font-medium elegant-link">Twitter / X</a> -->
                            <a href="#" class="text-sm font-medium elegant-link">GitHub</a>
                            <a href="#" class="text-sm font-medium elegant-link">LinkedIn</a>
                            <a href="#" class="text-sm font-medium elegant-link">Email</a>
                        </div>
                    </div>
                    <p class="copyright mt-12">
                        © <?= date('Y') ?> Alex.dev — All rights archived.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Prism JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-markup-templating.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-php.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-css.min.js"></script>
</body>
</html>
