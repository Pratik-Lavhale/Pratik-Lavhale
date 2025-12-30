<?php

$router->get('/api/v1/health', 'HealthController@index');

$router->post('/api/v1/auth/login', 'AuthController@login');
$router->post('/api/v1/auth/register', 'AuthController@register');
$router->post('/api/v1/auth/refresh', 'AuthController@refresh');
$router->post('/api/v1/auth/logout', 'AuthController@logout');

$router->get('/api/v1/products', 'ProductController@index');
$router->get('/api/v1/products/{id}', 'ProductController@show');
$router->post('/api/v1/products', 'ProductController@store');
$router->put('/api/v1/products/{id}', 'ProductController@update');
$router->delete('/api/v1/products/{id}', 'ProductController@destroy');

$router->get('/api/v1/sales', 'SaleController@index');
$router->get('/api/v1/sales/{id}', 'SaleController@show');
$router->post('/api/v1/sales', 'SaleController@store');

$router->get('/api/v1/inventory', 'InventoryController@index');
$router->get('/api/v1/inventory/{id}', 'InventoryController@show');
$router->put('/api/v1/inventory/{id}', 'InventoryController@update');
$router->post('/api/v1/inventory/adjust', 'InventoryController@adjust');

$router->get('/api/v1/customers', 'CustomerController@index');
$router->get('/api/v1/customers/{id}', 'CustomerController@show');
$router->post('/api/v1/customers', 'CustomerController@store');
$router->put('/api/v1/customers/{id}', 'CustomerController@update');
$router->delete('/api/v1/customers/{id}', 'CustomerController@destroy');

$router->get('/api/v1/users', 'UserController@index');
$router->get('/api/v1/users/{id}', 'UserController@show');
$router->post('/api/v1/users', 'UserController@store');
$router->put('/api/v1/users/{id}', 'UserController@update');
$router->delete('/api/v1/users/{id}', 'UserController@destroy');
