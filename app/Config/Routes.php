<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');
$routes->get('/projects', 'ProjectsController::index');
$routes->get('/projects/(:segment)', 'ProjectsController::show/$1');
$routes->get('/about', 'AboutController::index');
$routes->get('/contact', 'ContactController::index');
$routes->post('/contact', 'ContactController::store');
