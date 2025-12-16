<?php
/**
 * Werk löschen
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/Werk.php';

$auth = new Auth();
$auth->requireLogin();

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$werkModel = new Werk();
$werkModel->delete($_GET['id']);

header('Location: ./index.php?success=deleted');
exit;
