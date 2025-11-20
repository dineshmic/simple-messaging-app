<?php
require_once 'config.php';
session_start();

$page = $_GET['page'] ?? (is_logged_in() ? 'users' : 'login');

switch ($page) {
    case 'register':
        include 'register.php';
        break;
    case 'login':
        include 'login.php';
        break;
    case 'logout':
        session_unset();
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    case 'profile':
        require_login();
        include 'profile.php';
        break;
    case 'users':
        require_login();
        include 'users.php';
        break;
    case 'chat':
        require_login();
        include 'chat.php';
        break;
    default:
        include 'login.php';
}
