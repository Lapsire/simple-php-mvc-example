<?php

use App\Controllers\DashboardController;
use App\Controllers\UserController;

$router->get('/', [new DashboardController($logger), 'index']);

$router->post('/users/store', [new UserController($logger), 'store']);
$router->post('/users/delete', [new UserController($logger), 'delete']);

?>