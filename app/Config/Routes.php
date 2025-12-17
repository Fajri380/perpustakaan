<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('buku', 'BukuController::index');
$routes->get('buku/create', 'BukuController::create'); //menarik halaman form tambah data
$routes->post('buku/insert', 'BukuController::insert'); //mengirimkan data ke database
$routes->get('buku/edit/(:num)', 'BukuController::edit/$1'); //menarik data dari table
$routes->post('buku/update/(:num)', 'BukuController::update/$1'); //mengirm data ke database
$routes->get('buku/delete/(:num)', 'BukuController::delete/$1'); //menghapus data dari database database

$routes->get('kategori', 'KategoriController::index');
$routes->get('kategori/create', 'KategoriController::create'); //menarik halaman form tambah data
$routes->post('kategori/insert', 'KategoriController::insert'); //mengirimkan data ke database
$routes->get('kategori/edit/(:num)', 'KategoriController::edit/$1'); //mengirimkan data ke database
$routes->post('kategori/update/(:num)', 'KategoriController::update/$1'); //mengirimkan data ke database
$routes->get('kategori/delete(:num)', 'KategoriController::delete/$1'); //mengirimkan data ke database

$routes->get('anggota', 'AnggotaController::index');
$routes->get('anggota/create', 'AnggotaController::create'); //menarik halaman form tambah data
$routes->post('anggota/insert', 'AnggotaController::insert'); //mengirimkan data ke database
$routes->get('anggota/edit/(:num)', 'AnggotaController::edit/$1'); //mengirimkan data ke database
$routes->post('anggota/update/(:num)', 'AnggotaController::update/$1'); //mengirimkan data ke database
$routes->get('anggota/delete(:num)', 'AnggotaController::delete/$1'); //mengirimkan data ke database

$routes->get('peminjaman', 'PeminjamanController::index');
$routes->get('peminjaman/create', 'PeminjamanController::create'); //menarik halaman form tambah data
$routes->post('peminjaman/insert', 'PeminjamanController::insert'); //mengirimkan data ke database
$routes->get('peminjaman/edit/(:num)', 'PeminjamanController::edit/$1'); //mengirimkan data ke database
$routes->post('peminjaman/update/(:num)', 'PeminjamanController::update/$1'); //mengirimkan data ke database
$routes->get('peminjaman/delete(:num)', 'PeminjamanController::delete/$1'); //mengirimkan data ke database