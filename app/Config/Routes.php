<?php

use CodeIgniter\Router\RouteCollection;
use IonAuth\Controllers\Auth;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


$routes->get('auth', 'Auth::index');
$routes->match(['get','post'], 'auth/login', 'Auth::login');
$routes->get('auth/logout', 'Auth::logout');
$routes->match(['get','post'], 'auth/create_user', 'Auth::create_user');
