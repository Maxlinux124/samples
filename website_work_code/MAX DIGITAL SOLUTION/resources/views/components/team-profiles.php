<?php

declare(strict_types=1);

$teamMembers = require dirname(__DIR__) . '/data/team-members.php';
$teamVariant = $teamVariant ?? 'featured';
$teamOffset = isset($teamOffset) ? max(0, (int) $teamOffset) : 0;
$teamLimit = isset($teamLimit) ? max(0, (int) $teamLimit) : null;
$teamSlider = isset($teamSlider) && $teamSlider === true;
$visibleTeamMembers = array_slice($teamMembers, $teamOffset, $teamLimit);
?>
<div class="team-profiles team-profiles--<?= htmlspecialchars($teamVariant, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" data-motion-stagger<?= $teamSlider ? ' id="team-profiles-track" data-team-track' : '' ?>>
    <?php foreach ($visibleTeamMembers as $member): ?>
        <article class="team-profile-card" data-team-profile>
            <div class="team-profile-portrait" data-team-spotlight>
                <?php if (is_string($member['portrait'])): ?>
                    <img
                        src="<?= htmlspecialchars($member['portrait'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($member['portrait_alt'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        width="1152"
                        height="768"
                        loading="lazy"
                        decoding="async"
                    >
                <?php else: ?>
                    <div class="team-profile-placeholder" role="img" aria-label="Branded portrait placeholder for <?= htmlspecialchars($member['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <span class="team-profile-placeholder-mark" aria-hidden="true"><?= htmlspecialchars($member['portrait_mark'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                        <span class="team-profile-placeholder-caption" aria-hidden="true">Portrait<br>coming soon</span>
                    </div>
                <?php endif; ?>
                <span class="team-profile-portrait-index" aria-hidden="true">MDS / <?= htmlspecialchars($member['role_label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            </div>
            <div class="team-profile-copy">
                <p class="team-profile-role"><?= htmlspecialchars($member['role_label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                <h3><?= htmlspecialchars($member['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3>
                <ul class="team-profile-biography" aria-label="<?= htmlspecialchars($member['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> biography">
                    <?php foreach ($member['biography'] as $line): ?>
                        <li><?= htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </article>
    <?php endforeach; ?>
</div>
