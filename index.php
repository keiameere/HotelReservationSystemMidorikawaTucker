<?php

session_start();
date_default_timezone_set("Asia/Manila");

require_once __DIR__ . '/config/db.php';

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ReservationController.php';
require_once __DIR__ . '/controllers/BillingController.php';
require_once __DIR__ . '/controllers/AdminController.php';

$page   = $_GET['page'] ?? 'home';
$method = $_SERVER['REQUEST_METHOD'];

switch ($page) {

    case 'home':
        require __DIR__ . '/views/user/home.php';
        break;

    case 'company':
        require __DIR__ . '/views/user/company.php';
        break;

    case 'contact':
        require __DIR__ . '/views/user/contact.php';
        break;

    case 'reservation':
        $ctrl = new ReservationController($pdo);
        if ($method === 'POST' && isset($_POST['submit'])) {
            $ctrl->submitForm();
        } else {
            $ctrl->showForm();
        }
        break;

    case 'billing':
        $ctrl = new BillingController($pdo);
        $ctrl->show($_GET['id'] ?? null);
        break;

    case 'admin_login':
        $ctrl = new AuthController();
        if ($method === 'POST') {
            $ctrl->processLogin();
        } else {
            $ctrl->showLogin();
        }
        break;

    case 'admin_logout':
        (new AuthController())->logout();
        break;

    case 'admin':
        (new AdminController($pdo))->dashboard();
        break;

    case 'admin_save':
        if ($method === 'POST') {
            (new AdminController($pdo))->save();
        }
        break;

    case 'admin_delete':
        (new AdminController($pdo))->delete($_GET['id'] ?? null);
        break;

    default:
        http_response_code(404);
        echo "<h2>404 — Page not found</h2>";
        break;
}
