<?php

use App\Core\Router;

$router = new Router();

// Public Routes
$router->get('/', 'PublicController@index');
$router->get('/promo/:slug', 'PublicController@showPromo');
$router->get('/privacy', 'PublicController@privacy');
$router->get('/terms', 'PublicController@terms');

// Client Auth (Google)
$router->get('/auth/google', 'AuthController@googleRedirect');
$router->get('/auth/google/callback', 'AuthController@googleCallback');
$router->get('/logout', 'AuthController@logout'); // Handle both client and staff logout

// Staff/Admin Auth
$router->get('/staff/login', 'AuthController@showLogin');
$router->post('/staff/login', 'AuthController@login');

// Admin/Staff Protected Routes (Middleware applied in Controller)
$router->get('/dashboard', 'DashboardController@index');

// Promotions Management
$router->get('/promotions', 'PromotionController@index');
$router->get('/promotions/create', 'PromotionController@create'); // Form view
$router->post('/promotions/store', 'PromotionController@store'); // Save new
$router->get('/promotions/edit/:id', 'PromotionController@edit'); // Edit view
$router->post('/promotions/update/:id', 'PromotionController@update'); // Submit update
$router->post('/promotions/delete/:id', 'PromotionController@delete'); // Delete action

// Client Management (Internal)
$router->get('/clients', 'ClientController@index');
$router->get('/clients/create', 'ClientController@create');
$router->post('/clients/store', 'ClientController@store');
$router->get('/clients/edit/:id', 'ClientController@edit');
$router->post('/clients/update/:id', 'ClientController@update');

// Users Management (Admin Only)
$router->get('/users', 'UserController@index');
$router->get('/users/create', 'UserController@create');
$router->post('/users/store', 'UserController@store');

return $router;
