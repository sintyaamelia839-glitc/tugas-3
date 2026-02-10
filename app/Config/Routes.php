<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

/* Routes custom */
$route['home'] = 'home';

$route['berita'] = 'berita/index';
$route['berita/detail'] = 'berita/detail';

$routes->get('/berita', 'Berita::index');
$routes->get('/berita/detail/(:num)', 'Berita::detail/$1');

$routes->get('/mahasiswa', 'Mahasiswa::index');

$routes->get('/mahasiswa_views', 'MahasiswaController::index');
$routes->get('/mahasiswa_views/add', 'MahasiswaController::add');
$routes->post('/mahasiswa_views/save', 'MahasiswaController::save');

