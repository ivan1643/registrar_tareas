<?php
require_once __DIR__ . "/../app/controllers/TaskController.php";

$action = $_GET['action'] ?? 'index';
$controller = new TaskController();

switch ($action) {
    case 'create':  $controller->create(); break;
    case 'store':   $controller->store(); break;
    case 'edit':    $controller->edit(); break;
    case 'update':  $controller->update(); break;
    case 'detail':  $controller->detail(); break;
    case 'status':  $controller->changeStatus(); break;
    case 'delete':  $controller->delete(); break;
    default:        $controller->index(); break;
}
