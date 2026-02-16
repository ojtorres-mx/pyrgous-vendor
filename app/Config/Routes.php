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



/**
* Set CORS filter to routes that get/set data from/to an API.
*/
$routes->group('', ['filter' => 'cors'], static function (RouteCollection $routes): void 
{
    // Define your actual API routes here
    $routes->get('api/orders_numbers/(:any)',  [Orders::class,'getAndShowOrder/$1']);
    $routes->post('api/orders_numbers/(:any)', 'Orders::create');
    

    // Handle OPTIONS requests for the API endpoints
    // The CORS filter will process these requests
    $routes->options('api/orders_numbers', static function () 
    {
        // You can set a 204 No Content status code
        return service('response')->setStatusCode(204);
    });


    // A generic handler for all other OPTIONS requests within the group
    $routes->options('api/(:any)', static function () 
    {
        return service('response')->setStatusCode(204);
    });
});


/**
* Normal routes for 'Vendors' and standard/normal 'users'.
*/
$routes->group('vendor', ['filter' => 'group: vendor, user, session'], static function ($routes) 
{
    // Define all the vendor routes
    $routes->get('',                'VendorController::dashboard');  
    $routes->get('/',               'VendorController::dashboard');  
    $routes->get('dashboard',       'VendorController::dashboard');
    $routes->get('login',           'Login::showLoginForm');
    $routes->get('order/(.*)',      [Orders::class,'getAndShowOrder/$1']);

    $routes->resource('orders',     ['controller' => 'Orders']);
});


// ---------------------------------------------------------------------------



