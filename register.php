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

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        $check = $pdo->prepare(
            "SELECT id FROM users WHERE username = ?"
        );

        $check->execute([$username]);

        if ($check->fetch()) {

            $error = 'Username already exists.';

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $insert = $pdo->prepare(
                "INSERT INTO users (username, password) VALUES (?, ?)"
            );

            $insert->execute([$username, $hashedPassword]);

            header('Location: login.php');
            exit;
        }
    }
}

// Load Blade
require_once 'blade.php';

echo $blade->run('register', [
    'error' => $error,
    'old' => $old
]);