<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('mahasiswa', 'Mahasiswa::index');

$routes->get('mahasiswa/getData', 'Mahasiswa::getData');

$routes->get('mahasiswa/getById/(:num)', 'Mahasiswa::getById/$1');

$routes->post('mahasiswa/store', 'Mahasiswa::store');

$routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');

$routes->delete('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');