<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//AUTH
$routes->post('auth/login', 'Auth::login');
$routes->post('auth/register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

//ADMIN
$routes->get('admin', 'Admin::index');
$routes->get('admin/(:segment)', 'Admin::device/$1');

// Custodian
$routes->get('custodian', 'Custodian::index');
$routes->get('custodian/scan', 'Custodian::scan');
$routes->get('custodian/item/(:segment)', 'Custodian::item/$1');
$routes->get('custodian/uniforms', 'Custodian::uniforms');
$routes->get('custodian/id-renewals', 'Custodian::renewals');
$routes->get('custodian/alerts', 'Custodian::alerts');
$routes->post('custodian/stock', 'Custodian::stock');