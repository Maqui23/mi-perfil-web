<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/login', 'Login::index');
$routes->get('/logout', 'Login::logout');
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/productos', 'Productos::index');
$routes->post('/productos/guardar', 'Productos::guardar');
$routes->get('/productos/eliminar/(:num)', 'Productos::eliminar/$1');
$routes->get('/clientes', 'Clientes::index');
$routes->post('/clientes/guardar', 'Clientes::guardar');
$routes->get('/clientes/eliminar/(:num)', 'Clientes::eliminar/$1');
$routes->get('/ventas/nueva', 'Ventas::nueva');
$routes->post('/ventas/guardar', 'Ventas::guardar');
$routes->get('/ventas', 'Ventas::index');
$routes->get('/usuarios/password', 'Usuarios::password');
$routes->post('/usuarios/actualizar_password', 'Usuarios::actualizar_password');
$routes->post('/ventas/precio_ajax', 'Ventas::obtener_precio_ajax');
$routes->get('/ventas/detalle/(:num)', 'Ventas::detalle/$1');