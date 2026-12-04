<?php

declare(strict_types=1);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <meta name="theme-color" content="#f5f7ff">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <script>
        (() => {
            try {
                if (localStorage.getItem("mds-color-theme") === "monochrome") {
                    document.documentElement.dataset.theme = "monochrome";
                }
            } catch (error) {
                if (!(error instanceof DOMException) || error.name !== "SecurityError") {
                    throw error;
                }
            }
        })();
    </script>
    <link rel="stylesheet" href="/assets/css/site.css">
    <script src="/assets/js/site.js" defer></script>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <?php require dirname(__DIR__) . '/components/site-header.php'; ?>
    <main id="main-content">
        <?= $pageContent ?>
    </main>
    <?php require dirname(__DIR__) . '/components/site-footer.php'; ?>
    <div class="floating-actions" aria-label="Quick contact actions">
        <a class="whatsapp-launcher" href="https://wa.me/" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp inquiry — configure the verified business number in website settings">
            <span aria-hidden="true">WA</span>
        </a>
        <a class="chatbot-launcher" href="/contact" aria-label="Open guided project inquiry">
            <span aria-hidden="true">✦</span>
            <span>Project inquiry</span>
        </a>
    </div>
</body>
</html>
