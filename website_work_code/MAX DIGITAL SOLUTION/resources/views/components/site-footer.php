<?php

declare(strict_types=1);

$socialLinks = [
    ['label' => 'GitHub', 'href' => 'https://github.com/', 'mark' => 'GH'],
    ['label' => 'Facebook', 'href' => 'https://www.facebook.com/', 'mark' => 'f'],
    ['label' => 'Instagram', 'href' => 'https://www.instagram.com/', 'mark' => 'IG'],
    ['label' => 'X', 'href' => 'https://x.com/', 'mark' => 'X'],
    ['label' => 'LinkedIn', 'href' => 'https://www.linkedin.com/', 'mark' => 'in'],
];
?>
<footer class="site-footer">
    <div class="footer-main" data-motion-reveal>
        <a class="footer-wordmark" href="/" aria-label="MAX DIGITAL SOLUTION home">
            <img src="/assets/images/brand/max-digital-solution-logo.png" alt="" width="768" height="768" loading="lazy" decoding="async">
        </a>
        <p>
            Your Vision. Our Digital Expertise.
            <span class="footer-client-note">Tell us about your goals, and let’s plan a digital solution for your business.</span>
        </p>
        <a class="footer-contact" href="#contact">
            Have a project in mind?
            <span aria-hidden="true">↗</span>
        </a>
    </div>
    <nav class="footer-social-links" aria-label="Social media links">
        <?php foreach ($socialLinks as $socialLink): ?>
            <a
                class="footer-social-link"
                href="<?= htmlspecialchars($socialLink['href'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                aria-label="<?= htmlspecialchars($socialLink['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                target="_blank"
                rel="noopener noreferrer"
            >
                <span aria-hidden="true"><?= htmlspecialchars($socialLink['mark'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="footer-bottom" data-motion-reveal>
        <span>&copy; <?= date('Y') ?> MAX DIGITAL SOLUTION. All rights reserved.</span>
        <span>Made for what comes next.</span>
    </div>
</footer>
