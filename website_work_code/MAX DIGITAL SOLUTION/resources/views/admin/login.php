<section class="admin-login-shell">
    <a class="admin-wordmark" href="/">MAX DIGITAL<span>.</span></a>
    <div class="admin-login-card">
        <p class="admin-kicker">Secure administration</p>
        <h1>Sign in</h1>
        <?php if (!empty($loginError)): ?>
            <p class="admin-error" role="alert"><?= htmlspecialchars($loginError, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <?php endif; ?>
        <form action="/admin/login" method="post" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <label>Email address<input type="email" name="email" maxlength="254" autocomplete="username" required></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            <button type="submit">Sign in <span aria-hidden="true">→</span></button>
        </form>
    </div>
</section>
