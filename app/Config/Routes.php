<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

// dashboard role
$routes->get('/owner/dashboard', 'Owner::index');
$routes->get('/admin/dashboard', 'Admin::index');
$routes->get('/kasir/dashboard', 'Kasir::index');

$routes->get('/admin/mobil', 'Admin::mobil');

$routes->get('/admin/mobil/tambah', 'Admin::tambahMobil');
$routes->post('/admin/mobil/simpan', 'Admin::simpanMobil');