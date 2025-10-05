<?php

require_once '../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Requests\Request;
use FastRoute\Dispatcher;
use App\Models\DatabaseConnection;

// Controllers
use App\Controllers\HomeController;
use App\Controllers\IntroController;
use App\Controllers\LoginController;
use App\Controllers\ContactController;
use App\Controllers\RegisterController;
use App\Controllers\TestimonialController;
use App\Controllers\CompaniesController;
use App\Controllers\SocialController;
use App\Controllers\FaqController;
use App\Controllers\WorkController;
use App\Controllers\ServiceController;

// Models
use App\Models\Company;

session_start();

// Load environment variables
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

require_once 'helpers.php';

// Prepare our DB connection
$dbConn = new DatabaseConnection;
$pdo = $dbConn->databaseConnection();

// Define our routes
$dispatcher = \FastRoute\simpleDispatcher(require_once '../routes/web.php');

// Dispatch the route and handle the request
$routeInfo = $dispatcher->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

switch ($routeInfo[0]) {
    case Dispatcher::NOT_FOUND:
        echo '404 - PAGE NOT FOUND';
        break;

    case Dispatcher::FOUND:
        [$controllerClass, $controllerMethod] = $routeInfo[1];
        $vars = $routeInfo[2];

        // ✅ Handle CompaniesController separately
        if ($controllerClass === CompaniesController::class) {
            $companyModel = new Company($pdo);
            $controller = new $controllerClass($companyModel);

        // ✅ Other controllers that need PDO
        } elseif (
            $controllerClass === RegisterController::class || 
            $controllerClass === LoginController::class ||
            $controllerClass === TestimonialController::class || 
            $controllerClass === ServiceController::class || 
            $controllerClass === IntroController::class ||
            $controllerClass === ContactController::class ||
            $controllerClass === SocialController::class ||
            $controllerClass === FaqController::class ||
            $controllerClass === WorkController::class ||
            $controllerClass === HomeController::class
        )
    
        {
            $controller = new $controllerClass($pdo);

        // ✅ Controllers that don’t need dependencies
        } else {
            $controller = new $controllerClass();
        }

        $request = new Request();
        $controller->$controllerMethod($request, $vars);
        break;
}

