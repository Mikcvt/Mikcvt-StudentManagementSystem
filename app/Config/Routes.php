<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Routes
$routes->get('/', 'AuthController::login');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::loginUser');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::saveRegister');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/unauthorized', 'AuthController::unauthorized');


// RBAC PROTECTED ROUTES
// 1. Student Routes
$routes->group('', ['filter' => ['auth', 'student']], function($routes) {
    $routes->get('/student/dashboard', 'StudentController::dashboard');
});

// General Authenticated Routes (All Roles)
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/profile', 'ProfileController::show');
    $routes->get('/profile/edit', 'ProfileController::edit');
    $routes->post('/profile/update', 'ProfileController::update');
});

// 2. Teacher Routes
$routes->group('', ['filter' => ['auth', 'teacher']], function($routes) {
    $routes->get('/dashboard', 'Dashboard::index');

    // Attendance
    $routes->get('/attendance', 'AttendanceController::index');
    $routes->post('/attendance/save', 'AttendanceController::save');

    // CRUD Records (Students Management)
    $routes->get('/records', 'Records::index');
    $routes->get('/records/create', 'Records::create');
    $routes->post('/records/store', 'Records::store');
    $routes->get('/records/edit/(:num)', 'Records::edit/$1');
    $routes->post('/records/update/(:num)', 'Records::update/$1');
    $routes->get('/records/delete/(:num)', 'Records::delete/$1');
});

// 3. Admin Routes
$routes->group('/admin', ['filter' => ['auth', 'admin']], function($routes) {
    // Roles
    $routes->get('roles', '\App\Controllers\Admin\RoleController::index');
    $routes->get('roles/create', '\App\Controllers\Admin\RoleController::create');
    $routes->post('roles/store', '\App\Controllers\Admin\RoleController::store');
    $routes->get('roles/edit/(:num)', '\App\Controllers\Admin\RoleController::edit/$1');
    $routes->post('roles/update/(:num)', '\App\Controllers\Admin\RoleController::update/$1');
    $routes->get('roles/delete/(:num)', '\App\Controllers\Admin\RoleController::delete/$1');
    
    // Users
    $routes->get('users', '\App\Controllers\Admin\UserAdminController::index');
    $routes->post('users/assign-role/(:num)', '\App\Controllers\Admin\UserAdminController::assignRole/$1');
});

// API v1 Routes
$routes->post('api/v1/auth/token', 'Api\AuthController::issueToken');
$routes->group('api/v1', ['filter' => 'api_auth'], function ($routes) {
    $routes->delete('auth/token', 'Api\AuthController::revokeToken');
    $routes->get('students', 'Api\StudentsController::index');
    $routes->get('students/(:num)', 'Api\StudentsController::show/$1');
});