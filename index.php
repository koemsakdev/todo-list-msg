<?php
session_start();
require_once __DIR__ . '/db/db.php';
require_once __DIR__ . '/db/auth.php';

$db = dbConnect();

$page = $_GET['page'] ?? 'home';

$validPages = ['home', 'login', 'register', 'list', 'settings', '404'];

$current_user = null;

if (isset($_COOKIE['auth_token'])) {
    $token = $_COOKIE['auth_token'];

    $stmt = $db->prepare('SELECT * FROM users WHERE token = :token AND token_expired_at > NOW()');
    $stmt->execute(['token' => $token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $current_user = $user;
    }
}

if (!$current_user && !in_array($page, ['login', 'register'])) {
    header("Location: ?page=login");
    exit;
}

if ($current_user && in_array($page, ['login', 'register'])) {
    header("Location: ?page=home");
    exit;
}


// If user is NOT logged in and tries to access restricted pages, redirect to login
$restrictedPages = ['list', 'settings', 'home'];
if (!$current_user && in_array($page, $restrictedPages)) {
    header('Location: ?page=login');
    exit;
}

// Load the view if it exists
if (in_array($page, $validPages)) {
    $view = __DIR__ . '/views/' . $page . '.php';
} else {
    http_response_code(404);
    $view = __DIR__ . '/views/404.php';
}

// Include the main layout
include __DIR__ . '/views/layout.php';
