<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

// User Management
$routes->group('users', ['filter' => 'session'], function($routes) {
    // List is accessible by superadmin, kaprodi, and pimpinan
    $routes->get('/', 'UserController::index', ['filter' => 'group:superadmin,kaprodi,pimpinan']);
    
    // Create/Edit/Delete only for superadmin and kaprodi
    $routes->group('', ['filter' => 'group:superadmin,kaprodi'], function($routes) {
        $routes->get('create', 'UserController::create');
        $routes->post('store', 'UserController::store');
        $routes->get('edit/(:num)', 'UserController::edit/$1');
        $routes->post('update/(:num)', 'UserController::update/$1');
        $routes->get('delete/(:num)', 'UserController::delete/$1');
    });
});

// Prodi Management
$routes->group('prodi', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'ProdiController::index', ['filter' => 'group:superadmin,kaprodi,pimpinan']);
    
    // Only Super Admin can CRUD Prodi
    $routes->group('', ['filter' => 'group:superadmin'], function($routes) {
        $routes->get('create', 'ProdiController::create');
        $routes->post('store', 'ProdiController::store');
        $routes->get('edit/(:num)', 'ProdiController::edit/$1');
        $routes->post('update/(:num)', 'ProdiController::update/$1');
        $routes->get('delete/(:num)', 'ProdiController::delete/$1');
    });
});

// Dosen Management
$routes->group('dosen', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'DosenController::index', ['filter' => 'group:superadmin,kaprodi,pimpinan']);
    
    $routes->group('', ['filter' => 'group:superadmin,kaprodi'], function($routes) {
        $routes->get('create', 'DosenController::create');
        $routes->post('store', 'DosenController::store');
        $routes->get('edit/(:num)', 'DosenController::edit/$1');
        $routes->post('update/(:num)', 'DosenController::update/$1');
        $routes->get('delete/(:num)', 'DosenController::delete/$1');
    });
});

// Mahasiswa Management
$routes->group('mahasiswa', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'MahasiswaController::index', ['filter' => 'group:superadmin,kaprodi,pimpinan']);
    
    $routes->group('', ['filter' => 'group:superadmin,kaprodi'], function($routes) {
        $routes->get('create', 'MahasiswaController::create');
        $routes->post('store', 'MahasiswaController::store');
        $routes->get('edit/(:num)', 'MahasiswaController::edit/$1');
        $routes->post('update/(:num)', 'MahasiswaController::update/$1');
        $routes->get('delete/(:num)', 'MahasiswaController::delete/$1');
    });
});

service('auth')->routes($routes);
