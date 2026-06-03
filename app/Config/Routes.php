<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

// User Management
$routes->group('users', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'UserController::index', ['filter' => 'permission:admin.access']);
    
    $routes->group('', ['filter' => 'permission:users.*'], function($routes) {
        $routes->get('create', 'UserController::create');
        $routes->post('store', 'UserController::store');
        $routes->get('edit/(:num)', 'UserController::edit/$1');
        $routes->post('update/(:num)', 'UserController::update/$1');
        $routes->get('delete/(:num)', 'UserController::delete/$1');
    });
});

// Prodi Management
$routes->group('prodi', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'ProdiController::index', ['filter' => 'permission:data.view']);
    
    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        $routes->get('create', 'ProdiController::create');
        $routes->post('store', 'ProdiController::store');
        $routes->get('edit/(:num)', 'ProdiController::edit/$1');
        $routes->post('update/(:num)', 'ProdiController::update/$1');
        $routes->get('delete/(:num)', 'ProdiController::delete/$1');
    });
});

// Dosen Management
$routes->group('dosen', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'DosenController::index', ['filter' => 'permission:data.view']);
    
    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        $routes->get('create', 'DosenController::create');
        $routes->post('store', 'DosenController::store');
        $routes->get('edit/(:num)', 'DosenController::edit/$1');
        $routes->post('update/(:num)', 'DosenController::update/$1');
        $routes->get('delete/(:num)', 'DosenController::delete/$1');
    });
});

// Sertifikat Iduka Management
$routes->group('sertifikat-iduka', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'SertifikatIdukaController::index', ['filter' => 'permission:data.view']);
    
    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        $routes->get('create', 'SertifikatIdukaController::create');
        $routes->post('store', 'SertifikatIdukaController::store');
        $routes->get('edit/(:num)', 'SertifikatIdukaController::edit/$1');
        $routes->post('update/(:num)', 'SertifikatIdukaController::update/$1');
        $routes->get('delete/(:num)', 'SertifikatIdukaController::delete/$1');
    });
});

// Tridarma Management
$routes->group('tridarma', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'TridarmaController::index', ['filter' => 'permission:data.view']);
    
    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        $routes->get('create', 'TridarmaController::create');
        $routes->post('store', 'TridarmaController::store');
        $routes->get('edit/(:num)', 'TridarmaController::edit/$1');
        $routes->post('update/(:num)', 'TridarmaController::update/$1');
        $routes->get('delete/(:num)', 'TridarmaController::delete/$1');
    });
});

// Tendik Management
$routes->group('tendik', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'TendikController::index', ['filter' => 'permission:data.view']);
    
    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        $routes->get('create', 'TendikController::create');
        $routes->post('store', 'TendikController::store');
        $routes->get('edit/(:num)', 'TendikController::edit/$1');
        $routes->post('update/(:num)', 'TendikController::update/$1');
        $routes->get('delete/(:num)', 'TendikController::delete/$1');
    });
});

// Mahasiswa Management
$routes->group('mahasiswa', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'MahasiswaController::index', ['filter' => 'permission:data.view']);
    
    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        $routes->get('create', 'MahasiswaController::create');
        $routes->post('store', 'MahasiswaController::store');
        $routes->get('edit/(:num)', 'MahasiswaController::edit/$1');
        $routes->post('update/(:num)', 'MahasiswaController::update/$1');
        $routes->get('delete/(:num)', 'MahasiswaController::delete/$1');
    });
});

// Alumni Management
$routes->group('alumni', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'AlumniController::index', ['filter' => 'permission:data.view']);
    
    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        $routes->get('create', 'AlumniController::create');
        $routes->post('store', 'AlumniController::store');
        $routes->get('edit/(:num)', 'AlumniController::edit/$1');
        $routes->post('update/(:num)', 'AlumniController::update/$1');
        $routes->get('delete/(:num)', 'AlumniController::delete/$1');
    });
});

// Prestasi Management
$routes->group('prestasi', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'PrestasiController::index', ['filter' => 'permission:data.view']);

    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        $routes->get('create', 'PrestasiController::create');
        $routes->post('store', 'PrestasiController::store');
        $routes->get('edit/(:num)', 'PrestasiController::edit/$1');
        $routes->post('update/(:num)', 'PrestasiController::update/$1');
        $routes->get('delete/(:num)', 'PrestasiController::delete/$1');
    });
});

// MBKM Management
$routes->group('mbkm', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'MbkmController::index', ['filter' => 'permission:data.view']);

    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        $routes->get('create', 'MbkmController::create');
        $routes->post('store', 'MbkmController::store');
        $routes->get('edit/(:num)', 'MbkmController::edit/$1');
        $routes->post('update/(:num)', 'MbkmController::update/$1');
        $routes->get('delete/(:num)', 'MbkmController::delete/$1');
    });
});

// PKM Management (Masyarakat & Internasional)
$routes->group('pkm', ['filter' => 'session'], function($routes) {
    $routes->get('/', 'PkmController::index', ['filter' => 'permission:data.view']);
    
    $routes->group('', ['filter' => 'permission:data.manage'], function($routes) {
        // Masyarakat
        $routes->get('masyarakat/create', 'PkmController::createMasyarakat');
        $routes->post('masyarakat/store', 'PkmController::storeMasyarakat');
        $routes->get('masyarakat/edit/(:num)', 'PkmController::editMasyarakat/$1');
        $routes->post('masyarakat/update/(:num)', 'PkmController::updateMasyarakat/$1');
        $routes->get('masyarakat/delete/(:num)', 'PkmController::deleteMasyarakat/$1');

        // Internasional
        $routes->get('internasional/create', 'PkmController::createInternasional');
        $routes->post('internasional/store', 'PkmController::storeInternasional');
        $routes->get('internasional/edit/(:num)', 'PkmController::editInternasional/$1');
        $routes->post('internasional/update/(:num)', 'PkmController::updateInternasional/$1');
        $routes->get('internasional/delete/(:num)', 'PkmController::deleteInternasional/$1');
    });
});

service('auth')->routes($routes);
