<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group('/', static function ($routes) {
	$routes->get('', 'Home::index');
	$routes->post('login', 'Home::login');
	$routes->post('logout', 'Home::logout');
	$routes->get('layout', 'Home::dashboard');
	$routes->get('local', 'LocalController::index');
	$routes->post('local/compute', 'LocalController::compute');
});

// Admin Side Routes
$routes->group('admin', static function ($routes) {
	$routes->get('', 'AdminController::index');
	$routes->get('manage-users', 'AdminController::manageUsers');
	$routes->get('users', 'AdminController::users');
	$routes->post('users', 'AdminController::createUser');
	$routes->put('users/(:num)', 'AdminController::updateUser/$1');
	$routes->delete('users/(:num)', 'AdminController::deleteUser/$1');
	$routes->get('audit-trails', 'AdminController::auditTrails');
});
	