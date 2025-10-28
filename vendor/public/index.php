<?php


if (getenv('APP_ENV') === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

require_once __DIR__ . '/../vendor/autoload.php';

use TicketFlow\Controllers\LandingController;
use TicketFlow\Controllers\AuthController;
use TicketFlow\Controllers\DashboardController;
use TicketFlow\Controllers\TicketController;
use TicketFlow\Utils\Storage;
use TicketFlow\Utils\Auth;
use TicketFlow\Models\Ticket;

$config = require __DIR__ . '/../config/config.php';


$storagePath = __DIR__ . '/../storage/';
$storage = new Storage($storagePath);


$auth = new Auth($storage, $config['storage']['session']);


$ticketModel = new Ticket($storage);


$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader, [
    'debug' => getenv('APP_ENV') !== 'production',
    'cache' => getenv('APP_ENV') === 'production' ? __DIR__ . '/../storage/cache' : false,
]);


$landingController = new LandingController($twig);
$authController = new AuthController($twig, $auth);
$dashboardController = new DashboardController($twig, $auth, $ticketModel);
$ticketController = new TicketController($twig, $auth, $ticketModel);


$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

try {
    switch ($requestUri) {
        case '/':
            echo $landingController->index();
            break;
            
        case '/auth/login':
            echo $authController->login();
            break;
            
        case '/auth/signup':
            echo $authController->signup();
            break;
            
        case '/auth/logout':
            $authController->logout();
            break;
            
        case '/dashboard':
            echo $dashboardController->index();
            break;
            
        case '/tickets':
            echo $ticketController->index();
            break;
            
        default:
           
            http_response_code(404);
            echo $twig->render('404.html.twig', ['message' => 'Page not found']);
            break;
    }
} catch (Exception $e) {
  
    http_response_code(500);
    
    if (getenv('APP_ENV') === 'production') {
        echo "An error occurred. Please try again later.";
       
        error_log($e->getMessage());
    } else {
        echo "An error occurred: " . $e->getMessage();
    }
}