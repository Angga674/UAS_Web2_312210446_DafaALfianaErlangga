<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->post('api/login', 'AuthController::login');

$routes->resource('api/genre');
$routes->resource('api/penulis');
$routes->resource('api/buku');
$routes->resource('api/anggota');
$routes->resource('api/peminjaman');
