<?php

require_once 'session_config.php';
require_once 'connect.php';

$error = '';

$old = [
    'username' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $old['username'] = $username;

    $stmt = $pdo->prepare("
        SELECT id, username, password
        FROM users
        WHERE username = ?
    ");

    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;

    } else {

        $error = 'Incorrect username or password.';
    }
}

// Load Blade
require_once 'blade.php';

echo $blade->run('login', [
    'error' => $error,
    'old' => $old
]);