<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Orders;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


// login route by default
$routes->get('/', '\CodeIgniter\Shield\Controllers\LoginController::loginView');

// ---------------------------------------------------------------------------
// Shield Authentication Routes
service('auth')->routes($routes);

// routes to support loginRedirect() for redirecting users after login
$routes->group('vendor-dashboard', ['filter' => 'session'], function ($routes) {
    $routes->get('/',   'VendorController::index');
    $routes->get('lcp', 'VendorController::lcp');
});

$routes->group('vendor', ['filter' => 'group: vendor, user'], static function ($routes) {
    // Define all your vendor routes here
    $routes->resource('orders',     ['controller' => 'Orders']);
	$routes->get('order/(.*)',      [Orders::class,'getAndShowOrder/$1']);
});


// ---------------------------------------------------------------------------



