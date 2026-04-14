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
$routes->post('/admin/mobil/update', 'Admin::updateMobil');

$routes->get('/admin/user', 'Admin::user');
$routes->post('/admin/user/simpan', 'Admin::simpanUser');
$routes->get('admin/user/nonaktif/(:num)', 'Admin::nonaktif/$1');
$routes->get('admin/user/aktif/(:num)', 'Admin::aktif/$1');

// Transaksi Kasir
$routes->get('/kasir/transaksi', 'Kasir::transaksi');
$routes->post('/kasir/transaksi/simpan', 'Kasir::simpanTransaksi');
$routes->post('kasir/transaksi/selesai', 'Kasir::selesai');
$routes->post('kasir/transaksi/deleteRiwayat', 'Kasir::deleteRiwayat');

$routes->get('owner/dashboard', 'Owner::index');
$routes->get('owner/activity_log', 'Owner::activity_log');
$routes->post('owner/delete_log', 'Owner::delete_log');

$routes->get('owner/laporan', 'Owner::laporan');