<aside class="admin-sidebar">
    <a class="admin-wordmark" href="/admin/dashboard">MAX DIGITAL<span>.</span></a>
    <nav aria-label="Admin navigation">
        <a href="/admin/dashboard">Overview</a>
        <a href="/admin/inquiries">Inquiries</a>
        <a class="<?= $activeSection === 'services' ? 'is-active' : '' ?>" href="/admin/services">Services</a>
        <a class="<?= $activeSection === 'pricing' ? 'is-active' : '' ?>" href="/admin/pricing">Pricing</a>
        <a class="<?= $activeSection === 'projects' ? 'is-active' : '' ?>" href="/admin/projects">Projects</a>
        <a class="<?= $activeSection === 'settings' ? 'is-active' : '' ?>" href="/admin/settings">Website settings</a>
    </nav>
    <form action="/admin/logout" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <button type="submit">Sign out</button>
    </form>
</aside>
<section class="admin-content">
    <header class="admin-page-header"><div><p class="admin-kicker">Administration</p><h1><?= htmlspecialchars($sectionTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1></div></header>
    <section class="admin-panel"><p class="admin-empty">This management module is ready for the approved implementation phase. No content values are published or changed yet.</p></section>
</section>
