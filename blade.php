<?php

require_once __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

$views = __DIR__ . '/views';
$cache = __DIR__ . '/cache';

$blade = new BladeOne(
    $views,
    $cache,
    BladeOne::MODE_DEBUG
);

// Share login information with every Blade view
$blade->share('username', $_SESSION['username'] ?? '');
$blade->share('isLoggedIn', isset($_SESSION['user_id']));