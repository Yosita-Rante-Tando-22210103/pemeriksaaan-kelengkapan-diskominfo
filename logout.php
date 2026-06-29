<?php
require_once 'config/config.php';

if (isLoggedIn()) {
    logAudit($_SESSION['user_id'], 'logout', 'users', 'User logged out');
}

session_destroy();
redirect('login');
