<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__);

$publicPages = [
    '/about' => ['About Us', 'Learn about MAX DIGITAL SOLUTION and our approach.'],
    '/services' => ['Services', 'Explore our website, marketing, branding and media services.'],
    '/pricing' => ['Pricing', 'Compare the Basic, Pro and Ultra Pro packages.'],
    '/team' => ['Our Team', 'Meet the people behind MAX DIGITAL SOLUTION.'],
    '/vision' => ['Our Vision', 'See our direction, values and vision for digital growth.'],
    '/projects' => ['Projects', 'Explore the selected work of MAX DIGITAL SOLUTION.'],
    '/contact' => ['Contact', 'Start a conversation with MAX DIGITAL SOLUTION.'],
    '/privacy-policy' => ['Privacy Policy', 'How MAX DIGITAL SOLUTION handles website and inquiry data.'],
    '/terms' => ['Terms & Conditions', 'Terms for using MAX DIGITAL SOLUTION services.'],
];

$routes = [];

$renderAdminPage = static function (string $view, array $values = []) use ($projectRoot): void {
    $pageTitle = $values['pageTitle'] ?? 'Admin — MAX DIGITAL SOLUTION';
    foreach ($values as $key => $value) {
        $$key = $value;
    }

    ob_start();
    require $projectRoot . '/resources/views/admin/' . $view . '.php';
    $pageContent = ob_get_clean();
    if ($pageContent === false) {
        throw new RuntimeException('Unable to render admin view.');
    }

    header('Content-Type: text/html; charset=UTF-8');
    require $projectRoot . '/resources/views/admin/layout.php';
};

$requireAdmin = static function () use ($projectRoot): array {
    if (!isset($_SESSION['admin_authenticated']) || $_SESSION['admin_authenticated'] !== true) {
        header('Location: /admin/login');
        exit;
    }

    $databaseFactory = require $projectRoot . '/config/database.php';
    return [$databaseFactory, $databaseFactory()];
};

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$routes['GET /'] = static function () use ($projectRoot): void {
    $pageTitle = 'MAX DIGITAL SOLUTION — Your Vision. Our Digital Expertise.';
    $pageDescription = 'Professional digital services for businesses in India and internationally.';
    $navigation = [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'About', 'href' => '/about'],
        ['label' => 'Services', 'href' => '/services'],
        ['label' => 'Pricing', 'href' => '/pricing'],
        ['label' => 'Work', 'href' => '/projects'],
    ];

    ob_start();
    require $projectRoot . '/resources/views/pages/home.php';
    $pageContent = ob_get_clean();

    if ($pageContent === false) {
        throw new RuntimeException('Unable to render the homepage.');
    }

    header('Content-Type: text/html; charset=UTF-8');
    require $projectRoot . '/resources/views/layouts/main.php';
};

$routes['GET /admin/login'] = static function () use ($projectRoot, $renderAdminPage): void {
    if (isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true) {
        header('Location: /admin/dashboard');
        return;
    }

    $loginError = is_string($_SESSION['admin_login_error'] ?? null) ? $_SESSION['admin_login_error'] : '';
    unset($_SESSION['admin_login_error']);
    $renderAdminPage('login', [
        'pageTitle' => 'Admin sign in — MAX DIGITAL SOLUTION',
        'loginError' => $loginError,
    ]);
};

$routes['POST /admin/login'] = static function () use ($projectRoot): void {
    $submittedToken = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    $sessionToken = is_string($_SESSION['csrf_token'] ?? null) ? $_SESSION['csrf_token'] : '';
    if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(419);
        echo 'Your login session has expired. Refresh the page and try again.';
        return;
    }

    $email = is_string($_POST['email'] ?? null) ? strtolower(trim($_POST['email'])) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $validEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

    if (!$validEmail || $password === '') {
        $_SESSION['admin_login_error'] = 'Enter a valid email address and password.';
        header('Location: /admin/login');
        return;
    }

    try {
        $databaseFactory = require $projectRoot . '/config/database.php';
        $pdo = $databaseFactory();
        $attemptStatement = $pdo->prepare(
            'SELECT COUNT(*)
             FROM admin_login_attempts
             WHERE ip_address = :ip_address
               AND succeeded = 0
               AND attempted_at >= (UTC_TIMESTAMP - INTERVAL 15 MINUTE)'
        );
        $attemptStatement->execute([
            'ip_address' => is_string($_SERVER['REMOTE_ADDR'] ?? null) ? substr($_SERVER['REMOTE_ADDR'], 0, 45) : '',
        ]);
        if ((int) $attemptStatement->fetchColumn() >= 5) {
            $_SESSION['admin_login_error'] = 'Too many unsuccessful attempts. Try again later.';
            header('Location: /admin/login');
            return;
        }

        $statement = $pdo->prepare(
            'SELECT id, email, password_hash, display_name, is_active
             FROM admin_users
             WHERE email = :email
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $admin = $statement->fetch();
        $authenticated = is_array($admin)
            && (int) $admin['is_active'] === 1
            && password_verify($password, $admin['password_hash']);

        $recordAttempt = $pdo->prepare(
            'INSERT INTO admin_login_attempts (email, ip_address, succeeded)
             VALUES (:email, :ip_address, :succeeded)'
        );
        $recordAttempt->execute([
            'email' => $email,
            'ip_address' => is_string($_SERVER['REMOTE_ADDR'] ?? null) ? substr($_SERVER['REMOTE_ADDR'], 0, 45) : '',
            'succeeded' => $authenticated ? 1 : 0,
        ]);

        if (!$authenticated) {
            $_SESSION['admin_login_error'] = 'Sign-in details were not accepted.';
            header('Location: /admin/login');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_name'] = $admin['display_name'];

        $pdo->prepare(
            'UPDATE admin_users SET last_login_at = UTC_TIMESTAMP WHERE id = :id'
        )->execute(['id' => (int) $admin['id']]);

        header('Location: /admin/dashboard');
    } catch (Throwable $error) {
        error_log('Admin login failed: ' . $error->getMessage());
        $_SESSION['admin_login_error'] = 'Administration is temporarily unavailable.';
        header('Location: /admin/login');
    }
};

$routes['POST /admin/logout'] = static function (): void {
    $submittedToken = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    $sessionToken = is_string($_SESSION['csrf_token'] ?? null) ? $_SESSION['csrf_token'] : '';
    if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(419);
        echo 'Your login session has expired.';
        return;
    }

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $parameters = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $parameters['path'], $parameters['domain'], $parameters['secure'], $parameters['httponly']);
    }
    session_destroy();
    header('Location: /admin/login');
};

$routes['GET /admin/dashboard'] = static function () use ($projectRoot, $renderAdminPage, $requireAdmin): void {
    [, $pdo] = $requireAdmin();
    $newInquiryCount = (int) $pdo->query("SELECT COUNT(*) FROM client_inquiries WHERE status = 'new'")->fetchColumn();
    $totalInquiryCount = (int) $pdo->query('SELECT COUNT(*) FROM client_inquiries')->fetchColumn();
    $recentInquiries = $pdo->query(
        'SELECT client_name, required_service, budget_range, status, created_at
         FROM client_inquiries
         ORDER BY created_at DESC
         LIMIT 5'
    )->fetchAll();

    $renderAdminPage('dashboard', [
        'pageTitle' => 'Dashboard — MAX DIGITAL SOLUTION',
        'newInquiryCount' => $newInquiryCount,
        'totalInquiryCount' => $totalInquiryCount,
        'recentInquiries' => $recentInquiries,
    ]);
};

$routes['GET /admin/inquiries'] = static function () use ($projectRoot, $renderAdminPage, $requireAdmin): void {
    [, $pdo] = $requireAdmin();
    $inquiries = $pdo->query(
        'SELECT client_name, email, business_type, required_service, budget_range, status, created_at
         FROM client_inquiries
         ORDER BY created_at DESC
         LIMIT 100'
    )->fetchAll();

    $renderAdminPage('inquiries', [
        'pageTitle' => 'Inquiries — MAX DIGITAL SOLUTION',
        'inquiries' => $inquiries,
    ]);
};

$adminModules = [
    '/admin/services' => ['services', 'Services'],
    '/admin/pricing' => ['pricing', 'Pricing'],
    '/admin/projects' => ['projects', 'Projects'],
    '/admin/settings' => ['settings', 'Website settings'],
];

foreach ($adminModules as $path => [$activeSection, $sectionTitle]) {
    $routes['GET ' . $path] = static function () use ($projectRoot, $renderAdminPage, $requireAdmin, $activeSection, $sectionTitle): void {
        $requireAdmin();
        $renderAdminPage('placeholder', [
            'pageTitle' => $sectionTitle . ' — MAX DIGITAL SOLUTION',
            'activeSection' => $activeSection,
            'sectionTitle' => $sectionTitle,
        ]);
    };
}

$routes['POST /contact'] = static function () use ($projectRoot): void {
    header('Content-Type: text/html; charset=UTF-8');

    $submittedToken = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    $sessionToken = is_string($_SESSION['csrf_token'] ?? null) ? $_SESSION['csrf_token'] : '';
    if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(419);
        echo 'Your inquiry session has expired. Refresh the page and try again.';
        return;
    }

    require_once $projectRoot . '/app/Services/InquiryValidator.php';
    require_once $projectRoot . '/app/Repositories/InquiryRepository.php';

    $validator = new InquiryValidator();
    $result = $validator->validate($_POST);
    if (!$result['valid']) {
        $_SESSION['inquiry_errors'] = $result['errors'];
        $_SESSION['inquiry_old'] = $result['data'];
        header('Location: /contact');
        return;
    }

    try {
        $databaseFactory = require $projectRoot . '/config/database.php';
        $repository = new InquiryRepository($databaseFactory());
        $remoteAddress = is_string($_SERVER['REMOTE_ADDR'] ?? null)
            ? substr($_SERVER['REMOTE_ADDR'], 0, 45)
            : '';
        $userAgent = is_string($_SERVER['HTTP_USER_AGENT'] ?? null)
            ? $_SERVER['HTTP_USER_AGENT']
            : '';
        $inquiryId = $repository->create($result['data'], $remoteAddress, $userAgent);
        $conversationId = $repository->createConversation($inquiryId);
        $repository->addConversationMessages($conversationId, $result['data']);
    } catch (Throwable $error) {
        error_log('Inquiry submission failed: ' . $error->getMessage());
        $_SESSION['inquiry_errors'] = [
            'server' => 'The inquiry could not be saved. Please try again shortly.',
        ];
        $_SESSION['inquiry_old'] = $result['data'];
        header('Location: /contact');
        return;
    }

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['inquiry_success'] = 'Thank you. Your inquiry has been received.';
    unset($_SESSION['inquiry_errors'], $_SESSION['inquiry_old']);
    header('Location: /contact');
};

foreach ($publicPages as $path => [$title, $description]) {
    $routes['GET ' . $path] = static function () use ($projectRoot, $path, $title, $description): void {
        $pageTitle = $title . ' — MAX DIGITAL SOLUTION';
        $pageDescription = $description;
        $title = $title;
        $description = $description;
        $navigation = [
            ['label' => 'Home', 'href' => '/'],
            ['label' => 'About', 'href' => '/about'],
            ['label' => 'Services', 'href' => '/services'],
            ['label' => 'Pricing', 'href' => '/pricing'],
            ['label' => 'Work', 'href' => '/projects'],
        ];

        ob_start();
        require $projectRoot . '/resources/views/pages/public-page.php';
        $pageContent = ob_get_clean();

        if ($pageContent === false) {
            throw new RuntimeException('Unable to render ' . $title . '.');
        }

        header('Content-Type: text/html; charset=UTF-8');
        require $projectRoot . '/resources/views/layouts/main.php';
    };
}

 $servicePages = [
    '/services/website-development' => 'Website Development',
    '/services/seo-optimization' => 'SEO Optimization',
    '/services/social-media-marketing' => 'Social Media Marketing',
    '/services/branding-logo-design' => 'Branding and Logo Design',
    '/services/video-editing' => 'Video Editing',
    '/services/digital-advertising' => 'Digital Advertising',
    '/services/google-business-profile-optimization' => 'Google Business Profile Optimization',
];

foreach ($servicePages as $path => $serviceName) {
    $routes['GET ' . $path] = static function () use ($projectRoot, $path, $serviceName): void {
    $pageTitle = $serviceName . ' — MAX DIGITAL SOLUTION';
    $pageDescription = $serviceName . ' services from MAX DIGITAL SOLUTION.';
    $title = $serviceName;
    $navigation = [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'About', 'href' => '/about'],
        ['label' => 'Services', 'href' => '/services'],
        ['label' => 'Pricing', 'href' => '/pricing'],
        ['label' => 'Work', 'href' => '/projects'],
    ];

    ob_start();
    require $projectRoot . '/resources/views/pages/service-detail.php';
    $pageContent = ob_get_clean();

    if ($pageContent === false) {
        throw new RuntimeException('Unable to render service detail.');
    }

    header('Content-Type: text/html; charset=UTF-8');
    require $projectRoot . '/resources/views/layouts/main.php';
    };
};

return [
    ...$routes,
];
