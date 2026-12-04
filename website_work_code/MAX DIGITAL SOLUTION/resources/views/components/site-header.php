<?php

declare(strict_types=1);
?>
<header class="site-header">
    <div class="header-inner">
        <a class="wordmark" href="/" aria-label="Digital Solution home">
            <span class="wordmark-symbol" aria-hidden="true"><img src="/assets/images/brand/max-linux-logo.png" alt="" width="1152" height="768" decoding="async"></span>
            <span class="wordmark-name">DIGITAL<br>SOLUTION</span>
        </a>

        <button
            class="menu-toggle"
            type="button"
            aria-controls="primary-navigation"
            aria-expanded="false"
            aria-label="Open navigation"
        >
            <span></span>
            <span></span>
        </button>

        <nav class="site-navigation" id="primary-navigation" aria-label="Primary navigation">
            <?php foreach ($navigation as $item): ?>
                <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                    <?= htmlspecialchars($item['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <a class="header-action" href="#contact" aria-label="Start a project">
            <span class="header-action-label">Start a project</span>
            <span class="header-project-icon" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </span>
            <span class="arrow-mark" aria-hidden="true">↗</span>
        </a>

        <button class="theme-toggle" type="button" data-theme-toggle aria-pressed="true" aria-label="Switch to monochrome theme">
            <img class="theme-toggle-logo" src="/assets/images/brand/max-digital-solution-logo.png" alt="" width="768" height="768" decoding="async">
        </button>
    </div>
</header>
