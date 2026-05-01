<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Ganti ini agar saat buka localhost:8080 langsung muncul Login
// Halaman Utama (Landing Page)
$routes->get('/', 'Home::landing'); 

// Halaman Login & Prosesnya
$routes->get('login', 'Login::index');
$routes->post('login/auth', 'Login::auth');
$routes->get('login/logout', 'Login::logout');

// Halaman Explore (Untuk Pengunjung)
$routes->get('explore', 'Explore::index');

// Halaman Dashboard (Setelah Login)
$routes->get('dashboard', 'Home::index');