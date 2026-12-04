<?php if ($path !== '/about'): ?>
    <section class="public-page-hero">
        <p class="eyebrow" data-motion-reveal><span class="eyebrow-dot"></span> MAX DIGITAL SOLUTION</p>
        <h1 data-motion-reveal><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
        <p data-motion-reveal><?= htmlspecialchars($description, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    </section>
<?php endif; ?>

<?php if ($path === '/contact'): ?>
<section class="contact-page-grid">
    <div data-motion-reveal><p class="section-index">Project inquiry</p><h2>Tell us what<br><em>you need.</em></h2></div>
    <?php if (!empty($_SESSION['inquiry_success'])): ?>
        <div class="inquiry-success" role="status" data-motion-reveal>
            <p class="section-index">Inquiry received</p>
            <h3><?= htmlspecialchars($_SESSION['inquiry_success'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3>
            <p>WhatsApp handoff will be available when a verified business number is configured in the admin settings.</p>
        </div>
        <?php unset($_SESSION['inquiry_success']); ?>
    <?php else: ?>
    <div class="guided-inquiry" data-guided-inquiry data-motion-reveal>
        <div class="inquiry-progress"><span data-inquiry-progress>1</span> / 6</div>
        <?php if (!empty($_SESSION['inquiry_errors'])): ?>
            <p class="inquiry-server-error" role="alert">
                <?= htmlspecialchars(implode(' ', $_SESSION['inquiry_errors']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <?php
        $inquiryOld = is_array($_SESSION['inquiry_old'] ?? null) ? $_SESSION['inquiry_old'] : [];
        unset($_SESSION['inquiry_errors'], $_SESSION['inquiry_old']);
        ?>
        <form class="contact-placeholder" action="/contact" method="post" novalidate data-inquiry-form>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <div class="form-honeypot" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

            <div class="inquiry-step is-active" data-inquiry-step>
                <label>Client name<input type="text" name="name" maxlength="120" autocomplete="name" required></label>
            </div>
            <div class="inquiry-step" data-inquiry-step>
                <label>Business type<input type="text" name="business_type" maxlength="160" autocomplete="organization" required></label>
            </div>
            <div class="inquiry-step" data-inquiry-step>
                <label>Required service<select name="service" required><option value="">Choose a service</option><option>Website Development</option><option>SEO Optimization</option><option>Social Media Marketing</option><option>Branding and Logo Design</option><option>Video Editing</option><option>Digital Advertising</option><option>Google Business Profile Optimization</option><option>Not sure yet</option></select></label>
            </div>
            <div class="inquiry-step" data-inquiry-step>
                <label>Budget range<select name="budget" required><option value="">Choose a range</option><option>Under INR 25,000</option><option>INR 25,000-50,000</option><option>INR 50,000-1 lakh</option><option>INR 1 lakh-3 lakh</option><option>Above INR 3 lakh</option><option>Not sure yet</option></select></label>
            </div>
            <div class="inquiry-step" data-inquiry-step>
                <label>Project requirements<textarea name="requirements" rows="5" maxlength="3000" required></textarea></label>
            </div>
            <div class="inquiry-step" data-inquiry-step>
                <label>Email address<input type="email" name="email" maxlength="254" autocomplete="email" required></label>
            </div>

            <p class="inquiry-error" data-inquiry-error role="alert"></p>
            <div class="inquiry-actions">
                <button class="button button-outline" type="button" data-inquiry-back hidden>Back</button>
                <button class="button button-dark" type="button" data-inquiry-next>Continue <span aria-hidden="true">→</span></button>
                <button class="button button-dark" type="submit" data-inquiry-submit hidden>Send inquiry <span aria-hidden="true">↗</span></button>
            </div>
        </form>
    </div>
    <?php endif; ?>
</section>
<?php elseif ($path === '/about'): ?>
<div class="about-page">
    <section class="about-hero" aria-labelledby="about-hero-heading">
        <div class="about-hero-copy">
            <p class="eyebrow" data-motion-reveal><span class="eyebrow-dot"></span> About MAX DIGITAL SOLUTION</p>
            <h1 id="about-hero-heading" aria-label="Digital expertise with purpose." data-motion-text>Digital expertise<br><em>with purpose.</em></h1>
            <p class="about-hero-intro" data-motion-reveal>We help businesses communicate clearly, build a confident digital presence and move forward with purpose.</p>
            <a class="button button-dark" href="/contact" data-motion-reveal>Let’s talk <span aria-hidden="true">↗</span></a>
        </div>
        <figure class="about-hero-portrait" data-motion-reveal>
            <img
                src="/assets/images/team/sagar-sardar.png"
                alt="Sagar Sardar, Founder of MAX DIGITAL SOLUTION, wearing a MAX Linux hoodie."
                width="1152"
                height="768"
                fetchpriority="high"
                decoding="async"
            >
            <figcaption><span>MAX DIGITAL SOLUTION</span><span>India · International</span></figcaption>
        </figure>
    </section>

    <section class="about-story-section" aria-labelledby="about-story-heading">
        <div class="about-section-label" data-motion-reveal>
            <p class="section-index">01 — Who we are</p>
            <span class="about-section-mark" aria-hidden="true">M<span>.</span></span>
        </div>
        <div class="about-story-copy" data-motion-reveal>
            <h2 id="about-story-heading" aria-label="A digital partner for what's next." data-motion-text>A digital partner<br>for what’s <em>next.</em></h2>
            <p>MAX DIGITAL SOLUTION is a digital agency providing professional digital services to businesses in India and internationally. We bring strategy, design and digital execution together to help businesses present themselves clearly online.</p>
            <div class="about-linux-note">
                <span class="about-linux-mark" aria-hidden="true">MX</span>
                <div>
                    <p class="section-index">Part of our story</p>
                    <h3>MAX Linux</h3>
                    <p>MAX Linux is part of the wider MAX digital identity and reflects a practical interest in technology and adaptable solutions.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-purpose-section" aria-label="Our mission and vision">
        <article class="about-purpose-card about-purpose-card--mission" data-motion-reveal>
            <p class="section-index">02 — Our mission</p>
            <h2>Make digital<br><em>work useful.</em></h2>
            <p>Help businesses communicate clearly and grow digitally with thoughtful, professional solutions shaped around their needs.</p>
        </article>
        <article class="about-purpose-card about-purpose-card--vision" data-motion-reveal>
            <p class="section-index">03 — Our vision</p>
            <h2>Ideas into<br><em>clear experiences.</em></h2>
            <p>Contribute to a digital landscape where useful ideas can become clear experiences that help businesses move forward.</p>
        </article>
    </section>

    <section class="about-services-section" aria-labelledby="about-services-heading">
        <div class="about-section-heading" data-motion-reveal>
            <p class="section-index">04 — What we do</p>
            <h2 id="about-services-heading" aria-label="Services shaped around your goals." data-motion-text>Services shaped<br>around your <em>goals.</em></h2>
            <p>Practical digital services to help your business build, present and grow its online presence.</p>
        </div>
        <div class="about-service-list" data-motion-stagger>
            <div class="about-service-item"><span>01</span><h3>Website Development</h3><p>Responsive websites with clear structure and purposeful design.</p></div>
            <div class="about-service-item"><span>02</span><h3>SEO Optimization</h3><p>Search-focused improvements to help customers discover your business.</p></div>
            <div class="about-service-item"><span>03</span><h3>Social Media Marketing</h3><p>Consistent content and communication across social channels.</p></div>
            <div class="about-service-item"><span>04</span><h3>Branding &amp; Logo Design</h3><p>Visual identity foundations shaped around your business.</p></div>
            <div class="about-service-item"><span>05</span><h3>Video Editing</h3><p>Clear, polished video content for digital platforms.</p></div>
            <div class="about-service-item"><span>06</span><h3>Digital Advertising</h3><p>Campaign creative and setup to support your marketing goals.</p></div>
            <div class="about-service-item"><span>07</span><h3>Google Business Profile Optimization</h3><p>Improve the completeness and presentation of your local business profile.</p></div>
        </div>
    </section>

    <section class="team-section about-team-section" id="about-team" aria-labelledby="about-team-heading">
        <div class="team-section-heading" data-motion-reveal>
            <p class="section-index">05 — Our team</p>
            <h2 id="about-team-heading" aria-label="The people behind the work." data-motion-text>The people<br>behind the <em>work.</em></h2>
            <p class="team-section-intro">A shared commitment to clear communication and thoughtful digital solutions.</p>
        </div>
        <?php
        $teamVariant = 'detailed';
        $teamOffset = 0;
        $teamLimit = 2;
        require dirname(__DIR__) . '/components/team-profiles.php';
        ?>
    </section>

    <section class="about-approach-section" aria-labelledby="about-approach-heading">
        <div class="about-section-heading" data-motion-reveal>
            <p class="section-index">06 — Why choose us</p>
            <h2 id="about-approach-heading" aria-label="A considered way to move forward." data-motion-text>A considered way<br>to move <em>forward.</em></h2>
        </div>
        <div class="about-approach-list" data-motion-stagger>
            <article class="about-approach-item">
                <span>01</span>
                <div><h3>Clear communication</h3><p>We aim to keep discussions, expectations and next steps easy to understand.</p></div>
            </article>
            <article class="about-approach-item">
                <span>02</span>
                <div><h3>Thoughtful creativity</h3><p>We consider your business, audience and goals when shaping a digital direction.</p></div>
            </article>
            <article class="about-approach-item">
                <span>03</span>
                <div><h3>Useful solutions</h3><p>We focus on professional digital work that serves a clear purpose for your business.</p></div>
            </article>
        </div>
    </section>

    <section class="about-contact-cta" id="contact" aria-labelledby="about-cta-heading">
        <p class="section-index" data-motion-reveal>07 — Start a conversation</p>
        <div data-motion-reveal>
            <h2 id="about-cta-heading">Let’s make your<br><em>next step clear.</em></h2>
            <a class="button button-light" href="/contact">Discuss your project <span aria-hidden="true">↗</span></a>
        </div>
    </section>
</div>
<?php else: ?>
<section class="public-page-content">
    <p class="section-index" data-motion-reveal>Page foundation</p>
    <h2 data-motion-reveal>Clear direction.<br><em>Considered execution.</em></h2>
    <p data-motion-reveal>Detailed, approved content for this page will be added in the next content and CMS phase.</p>
    <a class="text-link" href="/contact" data-motion-reveal><span>Discuss a project</span><span aria-hidden="true">↗</span></a>
</section>
<?php endif; ?>
