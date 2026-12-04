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
