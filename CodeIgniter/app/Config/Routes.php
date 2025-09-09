<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/mahasiswa', 'Home::display');
$routes->get('/template', 'Home::index');
$routes->get('/berita', 'Berita::index');
$routes->get('/home', 'Home::index');