<aside class="admin-sidebar">
    <a class="admin-wordmark" href="/admin/dashboard">MAX DIGITAL<span>.</span></a>
    <nav aria-label="Admin navigation">
        <a class="is-active" href="/admin/dashboard">Overview</a>
        <a href="/admin/inquiries">Inquiries</a>
        <a href="/admin/services">Services</a>
        <a href="/admin/pricing">Pricing</a>
        <a href="/admin/projects">Projects</a>
        <a href="/admin/settings">Website settings</a>
    </nav>
    <form action="/admin/logout" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <button type="submit">Sign out</button>
    </form>
</aside>
<section class="admin-content">
    <header class="admin-page-header"><div><p class="admin-kicker">Dashboard overview</p><h1>Good to see you.</h1></div></header>
    <div class="admin-stat-grid">
        <article><p>New inquiries</p><strong><?= htmlspecialchars((string) $newInquiryCount, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong></article>
        <article><p>Total inquiries</p><strong><?= htmlspecialchars((string) $totalInquiryCount, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong></article>
        <article><p>Admin status</p><strong>Live</strong></article>
    </div>
    <section class="admin-panel">
        <div class="admin-panel-heading"><h2>Recent inquiries</h2><a href="/admin/inquiries">View all</a></div>
        <?php if ($recentInquiries === []): ?>
            <p class="admin-empty">No inquiries have been received yet.</p>
        <?php else: ?>
            <div class="admin-table-wrap"><table><thead><tr><th>Name</th><th>Service</th><th>Budget</th><th>Status</th><th>Received</th></tr></thead><tbody>
            <?php foreach ($recentInquiries as $inquiry): ?>
                <tr><td><?= htmlspecialchars($inquiry['client_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars($inquiry['required_service'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars($inquiry['budget_range'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars($inquiry['status'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars(substr($inquiry['created_at'], 0, 16), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</section>
