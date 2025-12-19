<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Crud::index');
$routes->post('/crear', 'Crud::crear');
$routes->get('/obtenerNombre/(:any)', 'Crud::obtenerNombre/$1');
$routes->post('/actualizar', 'Crud::actualizar');
$routes->get('/eliminar/(:any)', 'Crud::eliminar/$1');
$routes->get('/reporte/pdf', 'Reportes::pdf');
$routes->get('/reporte/excel', 'Reportes::excel');
$routes->get('/reporte/csv', 'Reportes::csv');
$routes->get('/reporte/grafico', 'Reportes::grafico');
