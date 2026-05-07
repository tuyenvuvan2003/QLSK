<?php
session_start();
require_once 'config/database.php';

// Simple Router
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'event';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Auth checks for admin
if ($controller == 'admin') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header("Location: index.php?controller=auth&action=login");
        exit();
    }
}

// Controller Routing
switch ($controller) {
    case 'auth':
        require_once 'controllers/AuthController.php';
        $authController = new AuthController($pdo);
        if (method_exists($authController, $action)) {
            $authController->$action();
        } else {
            echo "Action not found in AuthController";
        }
        break;
    case 'event':
        require_once 'controllers/EventController.php';
        $eventController = new EventController($pdo);
        if (method_exists($eventController, $action)) {
            $eventController->$action();
        } else {
            echo "Action not found in EventController";
        }
        break;
    case 'admin':
        require_once 'controllers/AdminController.php';
        $adminController = new AdminController($pdo);
        if (method_exists($adminController, $action)) {
            $adminController->$action();
        } else {
            echo "Action not found in AdminController";
        }
        break;
    case 'chatbot':
        require_once 'controllers/ChatbotController.php';
        $chatbotController = new ChatbotController($pdo);
        if (method_exists($chatbotController, $action)) {
            $chatbotController->$action();
        } else {
            echo json_encode(['error' => 'Action not found']);
        }
        break;
    default:
        echo "Controller not found";
        break;
}
?>
