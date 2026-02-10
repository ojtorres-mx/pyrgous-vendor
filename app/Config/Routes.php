<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Orders;

$routes->setAutoRoute(false);

/**
 * @var RouteCollection $routes
 */

// login route by default
$routes->get('/',       'Login::showLoginForm');
$routes->get('login',   'Login::showLoginForm');
$routes->post('login',  'Login::submitLoginForm');


// ---------------------------------------------------------------------------
// Shield Authentication Routes
service('auth')->routes($routes);

// app/Config/Routes.php


$routes->group('', ['filter' => 'cors'], static function (RouteCollection $routes): void {
    // Define your actual API routes here
    $routes->get('api/orders_numbers/(:any)',  [Orders::class,'getAndShowOrder/$1']);
    $routes->post('api/orders_numbers/(:any)', 'Orders::create');
    // ... other methods (PUT, DELETE)

    // Handle OPTIONS requests for the API endpoints
    // The CORS filter will process these requests
    $routes->options('api/orders_numbers', static function () {
        // You can set a 204 No Content status code
        return service('response')->setStatusCode(204);
    });

    // A generic handler for all other OPTIONS requests within the group
    $routes->options('api/(:any)', static function () {
        return service('response')->setStatusCode(204);
    });
});


// routes to support loginRedirect() for redirecting users after login
$routes->group('vendor-dashboard', ['filter' => 'session'], function ($routes) {
    $routes->get('/',       'Login::showLoginForm');
    $routes->get('lcp',     'VendorController::lcp');
     $routes->get('test',   'VendorController::test');
});

$routes->group('vendor', ['filter' => 'group: vendor, user'], static function ($routes) {
    // Define all your vendor routes here
    $routes->get('/',               'Login::showLoginForm');
    $routes->get('login',           'Login::showLoginForm');
    $routes->resource('orders',     ['controller' => 'Orders']);
	$routes->get('order/(.*)',      [Orders::class,'getAndShowOrder/$1']);
        
    $routes->get('dahsboard',       'VendorController::dashboard');
    $routes->get('lcp',             'VendorController::lcp');
    $routes->get('test',            'VendorController::test');
});


// ---------------------------------------------------------------------------



