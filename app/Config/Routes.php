<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');

// Lupa password
$routes->get('forgot-password', 'Password::forgot');
$routes->post('forgot-password', 'Password::sendLink');
$routes->get('reset-password/(:segment)', 'Password::reset/$1');
$routes->post('reset-password', 'Password::attemptReset');

// Halaman umum
$routes->get('bantuan', 'Pages::help');
$routes->get('game/(:segment)', 'Game::detail/$1');

// Checkout dan pesanan
$routes->post('checkout', 'Checkout::review');
$routes->post('checkout/process', 'Checkout::process');
$routes->get('pesanan-saya', 'Order::history');
$routes->get('order/(:segment)', 'Order::show/$1');
$routes->post('order/(:segment)/paid', 'Order::markPaid/$1');
$routes->get('order/(:segment)/snap-token', 'Order::snapToken/$1');
$routes->get('order/(:segment)/check', 'Order::checkStatus/$1');

// Admin
$routes->group('admin', ['filter' => 'admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    // Pesanan
    $routes->get('orders', 'Orders::index');
    $routes->post('orders/(:num)/status', 'Orders::updateStatus/$1');

    // Game
    $routes->get('games', 'Games::index');
    $routes->get('games/new', 'Games::create');
    $routes->post('games', 'Games::store');
    $routes->get('games/(:num)/edit', 'Games::edit/$1');
    $routes->post('games/(:num)', 'Games::update/$1');
    $routes->post('games/(:num)/delete', 'Games::delete/$1');

    // Produk
    $routes->get('products', 'Products::index');
    $routes->get('products/new', 'Products::create');
    $routes->post('products', 'Products::store');
    $routes->get('products/(:num)/edit', 'Products::edit/$1');
    $routes->post('products/(:num)', 'Products::update/$1');
    $routes->post('products/(:num)/delete', 'Products::delete/$1');

    // Banner
    $routes->get('banners', 'Banners::index');
    $routes->get('banners/new', 'Banners::create');
    $routes->post('banners', 'Banners::store');
    $routes->get('banners/(:num)/edit', 'Banners::edit/$1');
    $routes->post('banners/(:num)', 'Banners::update/$1');
    $routes->post('banners/(:num)/delete', 'Banners::delete/$1');

    // Metode pembayaran
    $routes->get('payments', 'PaymentMethods::index');
    $routes->get('payments/new', 'PaymentMethods::create');
    $routes->post('payments', 'PaymentMethods::store');
    $routes->get('payments/(:num)/edit', 'PaymentMethods::edit/$1');
    $routes->post('payments/(:num)', 'PaymentMethods::update/$1');
    $routes->post('payments/(:num)/delete', 'PaymentMethods::delete/$1');
});