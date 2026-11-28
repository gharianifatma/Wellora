
<?php
echo '<h1 style="color:red;">JE SUIS DANS LE BON INDEX.PHP</h1>';
exit;
// ==========================================
// SESSION
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==========================================
// CONTROLLERS
// ==========================================

require_once __DIR__ . '/Controllers/UserController.php';
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/AdminController.php';
require_once __DIR__ . '/Controllers/PatientController.php';
require_once __DIR__ . '/Controllers/PsychologueController.php';
require_once __DIR__ . '/Controllers/SessionController.php';

// ==========================================
// ROUTING HELPERS
// ==========================================

function redirectTo(string $page): never
{
    header('Location: index.php?page=' . urlencode($page));
    exit;
}

// ==========================================
// GET REQUESTED PAGE
// ==========================================

$page = $_GET['page'] ?? 'home';
echo '<h2>Page reçue : ' . htmlspecialchars($page) . '</h2>';
exit;
if (!is_string($page)) {
    http_response_code(400);
    exit('Page invalide.');
}

// ==========================================
// AUTHENTICATION CONTROLLER
// ==========================================

$authController = new AuthController();
$authController->refresh();

// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

if ($page === 'login') {
    $authController->login();
    exit;
}

if ($page === 'register') {
    $authController->register();
    exit;
}

if ($page === 'register-submit') {
    $authController->registerSubmit();
    exit;
}

if ($page === 'login-submit') {

    AuthController::requirePost();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $success = $authController->authenticate($email, $password);

    if ($success) {

        $role = $_SESSION['user']['role'] ?? '';

        if ($role === 'admin') {
            redirectTo('admin');
        }

        if ($role === 'student') {
            redirectTo('patient');
        }

        if ($role === 'counselor') {
            redirectTo('psychologue');
        }

        redirectTo('home');
    }

    redirectTo('login');
}

if ($page === 'demo-login') {
    $authController->demoLogin();
    exit;
}

if ($page === 'logout') {
    $authController->logout();
    redirectTo('home');
}

// ==========================================
// PASSWORD RESET ROUTES
// ==========================================

if ($page === 'forgot-password') {
    $authController->forgotPassword();
    exit;
}

if ($page === 'forgot-password-submit') {
    $authController->forgotPasswordSubmit();
    exit;
}

if ($page === 'reset-password') {
    $authController->resetPassword();
    exit;
}

if ($page === 'reset-password-submit') {
    $authController->resetPasswordSubmit();
    exit;
}

// ==========================================
// SESSION MANAGEMENT ROUTE
// ==========================================

if ($page === 'sessions') {

    if (!isset($_SESSION['user'])) {
        redirectTo('login');
    }

    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Accès refusé : réservé aux administrateurs.');
    }

    $sessionController = new SessionController();
    $sessionController->index();
    exit;
}

// ==========================================
// USER MANAGEMENT ROUTES
// ==========================================

$userRoutes = [
    'users' => 'index',
    'manage-users' => 'index',
    'psychologues' => 'psychologues',
    'ban-user' => 'banUser',
    'unban-user' => 'unbanUser',
    'user-delete' => 'deleteUser',
    'account' => 'account',
    'update-profile' => 'updateProfile',
    'delete-own-account' => 'deleteOwnAccount'
];

if (isset($userRoutes[$page])) {

    if (!isset($_SESSION['user'])) {
        redirectTo('login');
    }

    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Accès refusé : réservé aux administrateurs.');
    }

    if (!empty($_SESSION['user']['demo'])) {
        exit(
            'Gestion MySQL indisponible en mode démonstration.
            <a href="index.php?page=admin">Retour au dashboard</a>'
        );
    }

    $controller = new UserController();
    $action = $userRoutes[$page];

    if ($page === 'delete-own-account') {
        redirectTo(
            $controller->deleteOwnAccount() ? 'home' : 'account'
        );
    }

    $controller->$action();

    if (in_array($page, ['ban-user', 'unban-user', 'user-delete'], true)) {
        redirectTo('users');
    }

    if ($page === 'update-profile') {
        redirectTo('account');
    }

    exit;
}

// ==========================================
// DASHBOARD ROUTES
// ==========================================

$dashboardRoutes = [

    'admin' => [
        AdminController::class,
        'index',
        'admin'
    ],

    'manage-doctors' => [
        AdminController::class,
        'manageDoctors',
        'admin'
    ],

    'add-doctor' => [
        AdminController::class,
        'addDoctor',
        'admin'
    ],

    'admin-all-appointments' => [
        AdminController::class,
        'allAppointments',
        'admin'
    ],

    'manage-schedules' => [
        AdminController::class,
        'manageSchedules',
        'admin'
    ],

    'settings' => [
        AdminController::class,
        'settings',
        'admin'
    ],

    'patient' => [
        PatientController::class,
        'index',
        'student'
    ],

    'psychologue' => [
        PsychologueController::class,
        'index',
        'counselor'
    ]
];

// Check dashboard routes

if (isset($dashboardRoutes[$page])) {

    [$class, $method, $requiredRole] = $dashboardRoutes[$page];

    if (!isset($_SESSION['user'])) {
        redirectTo('login');
    }

    if (($_SESSION['user']['role'] ?? '') !== $requiredRole) {
        http_response_code(403);
        exit('Accès refusé.');
    }

    $controller = new $class();
    $controller->$method();

    exit;
}

// ==========================================
// PUBLIC FRONTEND PAGES
// ==========================================

$allowedPages = [
    'home',
    'about',
    'counselor',
    'services',
    'pricing',
    'blog',
    'blog-single',
    'contact',
    'booking'
];

if (in_array($page, $allowedPages, true)) {

    require_once __DIR__ . '/Views/front/pages/' . $page . '.php';
    exit;
}

// ==========================================
// PAGE NOT FOUND
// ==========================================

http_response_code(404);

require_once __DIR__ . '/Views/front/pages/home.php';

exit;
