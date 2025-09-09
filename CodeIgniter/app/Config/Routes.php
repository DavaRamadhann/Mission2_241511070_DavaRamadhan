<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Rute untuk Tugas 1: Display & Detail Mahasiswa
$routes->get('/mahasiswa', 'Mahasiswa::index');
$routes->get('/mahasiswa/(:num)', 'Mahasiswa::detail/$1');

// Rute untuk Tugas 2: Template v2
$routes->get('/v2', 'Page::index');
$routes->get('/v2/mahasiswa', 'Page::mahasiswa');

// Rute untuk Tugas 3: Login & Logout
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/logout', 'Login::logout');

// Rute untuk Tugas 4: Validasi Form
$routes->get('/form', 'Form::index');
$routes->post('/form/process', 'Form::process');