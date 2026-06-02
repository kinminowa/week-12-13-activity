<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/users', 'UserController::list');
$routes->get('/profile/(:num)', 'UserController::profile/$1');
$routes->post('/profile/upload/(:num)', 'UserController::uploadAvatar/$1');
