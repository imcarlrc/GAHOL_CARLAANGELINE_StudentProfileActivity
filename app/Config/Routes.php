<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- WEB ROUTES (Browser) ---
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::index');
$routes->get('logout', 'Auth::logout');
$routes->get('blocked', 'Auth::forbiddenPage');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registration');

$routes->get('dashboard', 'Home::index');

// Setting Routes (Web)
$routes->group('users', static function ($routes) {
    $routes->get('/', 'Settings::users');
    $routes->post('create-role', 'Settings::createRole');
    $routes->post('update-role', 'Settings::updateRole');
    $routes->delete('delete-role/(:num)', 'Settings::deleteRole/$1');

    $routes->get('role-access', 'Settings::roleAccess');
    $routes->post('create-user', 'Settings::createUser');
    $routes->post('update-user', 'Settings::updateUser');
    $routes->delete('delete-user/(:num)', 'Settings::deleteUser/$1');

    $routes->post('change-menu-permission', 'Settings::changeMenuPermission');
    $routes->post('change-menu-category-permission', 'Settings::changeMenuCategoryPermission');
    $routes->post('change-submenu-permission', 'Settings::changeSubMenuPermission');
});

$routes->group('menu-management', static function ($routes) {
    $routes->get('/', 'Settings::menuManagement');
    $routes->post('create-menu-category', 'Settings::createMenuCategory');
    $routes->post('create-menu', 'Settings::createMenu');
    $routes->post('create-submenu', 'Settings::createSubMenu');
});
$routes->get('menu','Menu::index');

// Activity Routes (Web)
$routes->get('about', 'PageController::about');
$routes->get('contact', 'PageController::contact');

// Student Info (Web View)
$routes->get('students', 'StudentInfo::index');
$routes->post('student/store', 'StudentInfo::store');
$routes->delete('student/delete/(:num)', 'StudentInfo::delete/$1');
$routes->get('student/edit/(:num)', 'StudentInfo::edit/$1');
$routes->post('student/update/(:num)', 'StudentInfo::update/$1');

// Profile Routes (Web)
$routes->get('profile', 'ProfileController::show');
$routes->get('profile/edit', 'ProfileController::edit');
$routes->post('profile/update', 'ProfileController::update');


// ════════════════════════════════════════════════════════════
//  API v1 — TOKEN-AUTHENTICATED JSON ENDPOINTS
// ════════════════════════════════════════════════════════════

/**
 * Login Route para sa API (Dito kumukuha ng Bearer Token)
 */
$routes->post('api/v1/auth/token', 'Api\AuthController::issueToken');

/**
 * Protected API Routes
 * Gumagamit ng 'namespace' para sa Controllers/Api folder
 * Gumagamit ng 'api_auth' filter para sa security
 */
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api', 'filter' => 'api_auth'], function ($routes) {

    // Revoke Token (Logout API)
    $routes->delete('auth/token', 'AuthController::revokeToken');

    // Students API endpoints
    // Path: http://localhost:8080/api/v1/students
    $routes->get('students', 'StudentsController::index');
    $routes->get('students/(:num)', 'StudentsController::show/$1');

});