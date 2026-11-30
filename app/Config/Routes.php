<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'RekomendasiController::index');
$routes->post('rekomendasi/proses', 'RekomendasiController::proses');
$routes->get('perhitungan', 'RekomendasiController::perhitungan');
$routes->get('produk', 'RekomendasiController::produk');
