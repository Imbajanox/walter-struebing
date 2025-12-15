<?php
/**
 * Logout-Funktionalität
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/Auth.php';

$auth = new Auth();
$auth->logout();

// Relative URL ohne .php für saubere URLs
header('Location: ./login.php');
exit;
