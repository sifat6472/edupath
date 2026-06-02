<?php
/**
 * Web Routes
 * RESTful routing structure with middleware-based protection
 */

/** @var \App\Core\Router $router */

// === Public Routes ===
$router->get('/', 'HomeController@index');

// Public — programs and scholarships browsable without login
$router->get('/programs', 'ProgramController@index');
$router->get('/programs/{id}', 'ProgramController@show');
$router->get('/scholarships', 'ScholarshipController@index');
$router->get('/scholarships/{id}', 'ScholarshipController@show');

$router->get('/api/search', 'SearchController@suggest');
// === Guest Routes (only for non-authenticated) ===
$router->group(['middleware' => ['GuestMiddleware']], function ($router) {
    $router->get('/login', 'AuthController@showLogin');
    $router->post('/login', 'AuthController@login');
    $router->get('/register', 'AuthController@showRegister');
    $router->post('/register', 'AuthController@register');
});

// === Authenticated Routes ===
$router->group(['middleware' => ['AuthMiddleware']], function ($router) {
    // Logout
    $router->post('/logout', 'AuthController@logout');

    // Preferences
    $router->get('/preferences', 'AuthController@showPreferences');
    $router->post('/preferences', 'AuthController@savePreferences');

    // Dashboard
    $router->get('/dashboard', 'DashboardController@index');
    $router->get('/notifications', 'DashboardController@notifications');
    $router->post('/notifications/{id}/read', 'DashboardController@markNotificationRead');
    $router->post('/notifications/mark-all-read', 'DashboardController@markAllNotificationsRead');

    // Profile
    $router->get('/profile', 'ProfileController@index');

    // Program applications
    $router->get('/programs/{id}/apply', 'ProgramController@apply');
    $router->post('/programs/{id}/apply', 'ProgramController@submitApplication');
    $router->post('/programs/{id}/save', 'ProgramController@toggleSave');

    // Scholarship applications
    $router->get('/scholarships/{id}/apply', 'ScholarshipController@apply');
    $router->post('/scholarships/{id}/apply', 'ScholarshipController@submitApplication');

    // Professors (auth-required)
    $router->get('/professors', 'ProfessorController@index');
    $router->get('/professors/{id}', 'ProfessorController@show');
    $router->get('/professors/{id}/contact', 'ProfessorController@contact');
    $router->post('/professors/{id}/contact', 'ProfessorController@sendContact');

    // Applications
    $router->get('/applications', 'ApplicationController@index');

    // Settings & account management
    $router->get('/settings', 'ProfileController@settings');
    $router->post('/settings/profile', 'ProfileController@updateProfile');
    $router->post('/settings/password', 'ProfileController@changePassword');
});
// === Admin Routes (require admin role) ===
$router->group(['middleware' => ['AuthMiddleware', 'AdminMiddleware'], 'prefix' => 'admin'], function ($router) {
    $router->get('/', 'AdminController@dashboard');
    $router->get('/students', 'AdminController@students');
    $router->get('/students/{id}', 'AdminController@studentDetails');
    $router->get('/applications', 'AdminController@applications');
    $router->get('/universities', 'AdminController@universities');
    $router->get('/professors', 'AdminController@professors');
});
