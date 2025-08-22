<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index'); // ✅ Home sebelum login
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::registerPost');

//routes buat kelola buku
$routes->get('/buku', 'Buku::index');
$routes->get('/buku/create', 'Buku::create');
$routes->post('/buku/store', 'Buku::store');
$routes->get('/buku/edit/(:num)', 'Buku::edit/$1');
$routes->post('/buku/update/(:num)', 'Buku::update/$1');
$routes->get('/buku/delete/(:num)', 'Buku::delete/$1');

//qr
$routes->get('/buku/qrcode/(:num)', 'Buku::qrcode/$1');


//validasi Peminjaman
$routes->get('/peminjaman/validasi', 'Peminjaman::validasi');
$routes->get('/peminjaman/setujui/(:num)', 'Peminjaman::setujui/$1');
$routes->get('/peminjaman/tolak/(:num)', 'Peminjaman::tolak/$1');

// //kelola rak buku
// $routes->get('/rak', 'Rak::index');
// $routes->get('/rak/create', 'Rak::create');
// $routes->post('/rak/store', 'Rak::store');
// $routes->get('/rak/edit/(:num)', 'Rak::edit/$1');
// $routes->post('/rak/update/(:num)', 'Rak::update/$1');
// $routes->get('/rak/delete/(:num)', 'Rak::delete/$1');

//laporan
$routes->get('/laporan', 'Laporan::index');
$routes->get('/laporan/exportPdf', 'Laporan::exportPdf');
$routes->get('/laporan/exportExcel', 'Laporan::exportExcel');


//pemijaman qr
$routes->get('/scan-qr', 'PeminjamanQR::scan');
$routes->post('/scan-qr/proses', 'PeminjamanQR::proses');
$routes->get('/scan-qr/pinjam/(:any)', 'PeminjamanQR::pinjam/$1');


//lihat rak buku
$routes->get('/rak', 'RakBuku::index');

//riwayat
$routes->get('/riwayat', 'Riwayat::index');

$routes->get('/peminjaman/form', 'Peminjaman::form');
$routes->post('/peminjaman/simpan', 'Peminjaman::simpan');
$routes->get('/peminjaman/validasi', 'Peminjaman::validasi');
$routes->get('/peminjaman/setuju/(:num)', 'Peminjaman::setuju/$1');
$routes->get('/peminjaman/tolak/(:num)', 'Peminjaman::tolak/$1');


$routes->get('/riwayat', 'Peminjaman::riwayat');

$routes->get('/pengembalian', 'Pengembalian::index');
$routes->get('/pengembalian/kembalikan/(:num)', 'Pengembalian::kembalikan/$1');

// routes.php
$routes->get('/pinjam/(:any)', 'Peminjaman::pinjamViaQR/$1');



