<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//AUTH
$routes->post('auth/login', 'Auth::login');
$routes->post('auth/register', 'Auth::register');
$routes->post('logout', 'Auth::logout');
$routes->get('logout', 'Auth::logout');   // lets plain logout links work

// School Administrator
$routes->group('admin', ['filter' => 'auth:admin'], static function (RouteCollection $routes): void {
    $routes->get('', 'Admin::index');
    $routes->get('students', 'Admin::students');
    $routes->get('staff', 'Admin::staff');
    $routes->post('staff/save', 'Admin::saveStaff');
    // Keep specific admin routes above this catch-all device slug.
    $routes->get('(:segment)', 'Admin::device/$1');
});

// Staff
$routes->group('staff', ['filter' => 'auth:staff'], static function (RouteCollection $routes): void {
    $routes->get('', 'Staff::index');
    // Keep specific staff routes above this catch-all page slug.
    $routes->get('(:segment)', 'Staff::page/$1');
});

// Student
$routes->group('student', ['filter' => 'auth:student'], static function (RouteCollection $routes): void {
    $routes->get('', 'Student::index');
    $routes->get('history', 'Student::history');
    $routes->get('claims', 'Student::claims');
    $routes->get('safety', 'Student::safety');
    $routes->get('profile', 'Student::profile');
});

// Property Custodian
$routes->get('custodian', 'Custodian::index');
$routes->get('custodian/scan', 'Custodian::scan');
$routes->get('custodian/item/(:segment)', 'Custodian::item/$1');
$routes->get('custodian/uniforms', 'Custodian::uniforms');
$routes->get('custodian/id-renewals', 'Custodian::renewals');
$routes->get('custodian/alerts', 'Custodian::alerts');
$routes->post('custodian/stock', 'Custodian::stock');
