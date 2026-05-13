<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// Tambahkan baris ini ke dalam file Routes.php
$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->get('mahasiswa/getData', 'Mahasiswa::getData');
$routes->post('mahasiswa/simpan', 'Mahasiswa::simpan');