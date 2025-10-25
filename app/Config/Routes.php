<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');

$routes->get('/','Admin\DashboardController');
$routes->get('dashboard','Admin\DashboardController::index');
// $routes->get('produk','Admin\ProdukController::index');
// $routes->get('produk/kategori-produk','Admin\ProdukController::kategori');
// $routes->post('produk/kategori-produk/tambah','Admin\ProdukController::simpan');
// $routes->post('produk/kategori-produk/edit/(:num)', 'Admin\ProdukController::ubah/$1');
// $routes->post('produk/kategori-produk/hapus/(:num)', 'Admin\ProdukController::hapus/$1');


// $routes->get('kendali','KendaliController::index');
// $routes->get('nilai-relay/(:num)','KendaliController::ubah/$1');
// $routes->get('sensor','SensorController::index');
// $routes->get('ceksuhu','SensorController::ceksuhu');
// $routes->get('cekkelembaban','SensorController::cekkelembaban');
// $routes->get('sensor/grafiksuhu','SensorController::getSuhu');
// $routes->get('terima-data/(:segment)/(:segment)', 'SensorController::update/$1/$2');
$routes->get('air', 'Admin\AirController::index');
$routes->get('air-update', 'Admin\AirController::update');
$routes->get('relay-control', 'Admin\AirController::kontrolRelay');
$routes->get('toggle-manual', 'Admin\AirController::toggleManual');
$routes->get('set-relay', 'Admin\AirController::setRelay');
