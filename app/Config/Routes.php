<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Login
$routes->get('/', 'Auth::login');
$routes->get('/login','Auth::login');
$routes->post('/login','Auth::validar');
$routes->get('/logout','Auth::logout');

// Dashboard
$routes->get('/dashboard','Dashboard::index');

// Productos
$routes->get('/productos','Productos::index');
$routes->post('/productos/guardar','Productos::guardar');

// Clientes
$routes->get('/clientes','Clientes::index');
$routes->post('/clientes/guardar','Clientes::guardar');

// Ventas
$routes->get('/ventas','Ventas::index');
$routes->post('/ventas/guardar','Ventas::guardar');

// 🔥 NUEVA RUTA (DETALLE DE VENTA)
$routes->get('/ventas/ver/(:num)', 'Ventas::ver/$1');

$routes->get('/clientes/eliminar/(:num)', 'Clientes::eliminar/$1');

$routes->get('/productos/eliminar/(:num)', 'Productos::eliminar/$1');

// Eliminar ventas
$routes->get('/ventas/eliminar/(:num)', 'Ventas::eliminar/$1');