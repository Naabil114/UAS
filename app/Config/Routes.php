<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Barang::index');


$routes->get('barang/create', 'Barang::create');
$routes->post('barang/store', 'Barang::store');
$routes->get('barang/edit/(:num)', 'Barang::edit/$1');
$routes->post('barang/update/(:num)', 'Barang::update/$1');
$routes->get('barang/delete/(:num)', 'Barang::delete/$1');

$routes->get('jenisbarang', 'JenisBarangController::index');
$routes->get('jenisbarang/create', 'JenisBarangController::create');
$routes->post('jenisbarang/store', 'JenisBarangController::store');
$routes->get('jenisbarang/edit/(:num)', 'JenisBarangController::edit/$1');
$routes->post('jenisbarang/update/(:num)', 'JenisBarangController::update/$1');
$routes->get('jenisbarang/delete/(:num)', 'JenisBarangController::delete/$1');

$routes->get('allform', 'Barang::all');
