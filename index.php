<?php
declare(strict_types=1);

$page = (string) ($_GET['page'] ?? '');
if ($page === '') {
    require __DIR__ . '/config/db.php';
    $page = empty($_SESSION['uid']) ? 'login' : 'dashboard';
    header('Location: ?page=' . $page);
    exit;
}

$routes = [
    'login' => 'modules/auth/login.php',
    'register' => 'modules/auth/register.php',
    'forgot_password' => 'modules/auth/forgot_password.php',
    'reset_password' => 'modules/auth/reset_password.php',
    'logged_out' => 'modules/auth/logged_out.php',
    'logout' => 'modules/auth/logout.php',
    'dashboard' => 'modules/dashboard.php',
    'users' => 'modules/coordinator/users.php',
    'rubric' => 'modules/coordinator/rubric.php',
    'groups' => 'modules/coordinator/groups.php',
    'defenses' => 'modules/coordinator/defenses.php',
    'release' => 'modules/coordinator/release.php',
    'results' => 'modules/coordinator/results.php',
    'revisions' => 'modules/coordinator/revisions.php',
    'scoresheet' => 'modules/coordinator/scoresheet.php',
    'score' => 'modules/panelist/score.php',
    'panel_revisions' => 'modules/panelist/revisions.php',
    'grade' => 'modules/student/grade.php',
    'group_view' => 'modules/adviser/group_view.php',
];

if (!isset($routes[$page])) {
    $page = 'dashboard';
}
require __DIR__ . '/' . $routes[$page];
