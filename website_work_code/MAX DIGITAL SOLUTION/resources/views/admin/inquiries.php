<aside class="admin-sidebar">
    <a class="admin-wordmark" href="/admin/dashboard">MAX DIGITAL<span>.</span></a>
    <nav aria-label="Admin navigation">
        <a href="/admin/dashboard">Overview</a>
        <a class="is-active" href="/admin/inquiries">Inquiries</a>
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
    <header class="admin-page-header"><div><p class="admin-kicker">Client inquiries</p><h1>Inbox</h1></div></header>
    <section class="admin-panel">
        <?php if ($inquiries === []): ?>
            <p class="admin-empty">No inquiries have been received yet.</p>
        <?php else: ?>
            <div class="admin-table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Business</th><th>Service</th><th>Budget</th><th>Status</th><th>Received</th></tr></thead><tbody>
            <?php foreach ($inquiries as $inquiry): ?>
                <tr><td><?= htmlspecialchars($inquiry['client_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars($inquiry['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars($inquiry['business_type'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars($inquiry['required_service'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars($inquiry['budget_range'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars($inquiry['status'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td><td><?= htmlspecialchars(substr($inquiry['created_at'], 0, 16), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</section>
