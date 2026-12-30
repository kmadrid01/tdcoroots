<?php
require_once __DIR__ . '/../includes/functions.php';
unset($_SESSION[ADMIN_SESSION_KEY]);
session_destroy();
redirect(SITE_URL . '/admin/login.php');
