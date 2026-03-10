<?php

require __DIR__ . '/vendor/autoload.php';

use Bramus\Router\Router;
use Dotenv\Dotenv;
use App\Controllers\CatsController;
use App\Models\Cat;

/**
* Load environment variables
*/
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

/**
* Database connection using ENV values
*/
$pdo = new PDO(
   "mysql:host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_NAME'] . ";charset=utf8mb4",
   $_ENV['DB_USER'],
   $_ENV['DB_PASS']
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/**
* Initialize Model and Controller
*/
$model = new Cat($pdo);
$controller = new CatsController($model);

/**
* Initialize Router
*/
$router = new Router();

/**
* Route prefix /cats
*/
$router->mount('/cats', function () use ($router, $controller) {

   // GET /cats
   $router->get('/', function () use ($controller) {
       $controller->index();
   });

   // GET /cats/{id}
   $router->get('/(\d+)', function ($id) use ($controller) {
       $controller->show($id);
   });

   // POST /cats
   $router->post('/', function () use ($controller) {
       $controller->store();
   });

   // PUT /cats/{id}
   $router->put('/(\d+)', function ($id) use ($controller) {
       $controller->update($id);
   });

   // DELETE /cats/{id}
   $router->delete('/(\d+)', function ($id) use ($controller) {
       $controller->destroy($id);
   });
});

/**
* Run the router
*/
$router->run();
