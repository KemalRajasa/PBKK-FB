<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Pages::home');
$routes->get('menu/(:segment)', 'Pages::menu/$1');
$routes->get('about', 'Pages::about');
$routes->get('cart', 'Pages::cart');
$routes->get('contact', 'Pages::contact');
$routes->post('contact', 'Contact::submit');

$routes->get('login', 'Auth::loginForm');
$routes->post('login', 'Auth::login');
$routes->get('register', 'Auth::registerForm');
$routes->post('register', 'Auth::register');
$routes->post('logout', 'Auth::logout');

// shortcut: no access control yet (latihan langkah 5); add an admin filter before deploying
$routes->group('admin', static function ($routes) {
    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/new', 'Admin\Products::new');
    $routes->post('products', 'Admin\Products::create');
    $routes->get('products/(:num)/edit', 'Admin\Products::edit/$1');
    $routes->post('products/(:num)', 'Admin\Products::update/$1');
    $routes->post('products/(:num)/delete', 'Admin\Products::delete/$1');
});
