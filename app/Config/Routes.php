<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Dashboard');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Dashboard
$routes->get('/', 'Dashboard::index');

// Categories
$routes->get('categories', 'Categories::index');
$routes->get('categories/create', 'Categories::create');
$routes->post('categories', 'Categories::store');
$routes->get('categories/(:num)/edit', 'Categories::edit/$1');
$routes->post('categories/(:num)/update', 'Categories::update/$1');
$routes->get('categories/(:num)/delete', 'Categories::delete/$1');

// Products
$routes->get('products', 'Products::index');
$routes->get('products/create', 'Products::create');
$routes->post('products', 'Products::store');
$routes->get('products/(:num)/edit', 'Products::edit/$1');
$routes->post('products/(:num)/update', 'Products::update/$1');
$routes->get('products/(:num)/delete', 'Products::delete/$1');

// Stock Movements
$routes->get('movements/create', 'StockMovements::create');
$routes->post('movements', 'StockMovements::store');
$routes->get('movements/filter/(:alpha)', 'StockMovements::filter/$1');
