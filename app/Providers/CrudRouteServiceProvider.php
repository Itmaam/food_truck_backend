<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CrudRouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Define a custom route macro for CRUD operations, add route except list
        // This macro allows you to define a set of CRUD routes for a given URI and controller.
        // It supports optional middleware for each route.
        // The macro takes the following parameters:
        // - $uri: The base URI for the CRUD routes (e.g., '/translations').
        // - $controller: The controller class that will handle the CRUD operations.
        // - $withoutMiddleware: An array of middleware to be excluded from the routes.
        // - $withMiddleware: An array of middleware to be applied to the routes.
        // The macro generates the following routes:
        // - GET /{uri}/list: List all resources (handled by the 'list' method of the controller).
        // - POST /{uri}/create: Create a new resource (handled by the 'create' method of the controller).
        // - GET /{uri}/{id}: Get a resource by ID (handled by the 'getById' method of the controller).
        // - PUT /{uri}/update/{id}: Update a resource by ID (handled by the 'update' method of the controller).`
        // - DELETE /{uri}/delete/{id}: Delete a resource by ID (handled by the 'delete' method of the controller).

        // The macro also allows you to specify middleware for each route using the 'withMiddleware' and 'withoutMiddleware' parameters.
        // The 'withMiddleware' parameter is applied to the route if specified, while the 'withoutMiddleware' parameter is applied only if specified.
        // This allows for flexible route definitions with optional middleware.
        // The macro is defined using the 'Route::macro' method, which allows you to create custom route definitions in Laravel.
        // The macro is defined within the 'boot' method of the service provider, ensuring that it is available for use throughout the application.
        Route::macro('crud', function ($uri, $controller, $withoutMiddleware = [], $withMiddleware = []) {
            $routes = [
                ['method' => 'get', 'uri' => '/list', 'action' => 'list'],
                ['method' => 'post', 'uri' => '/create', 'action' => 'create'],
                ['method' => 'get', 'uri' => '/{id}', 'action' => 'getById'],
                ['method' => 'put', 'uri' => '/update/{id}', 'action' => 'update'],
                ['method' => 'delete', 'uri' => '/delete/{id}', 'action' => 'delete'],
            ];

            foreach ($routes as $route) {
                $routeDefinition = Route::match(
                    [$route['method']], // Support GET, POST, PUT, DELETE
                    "{$uri}{$route['uri']}",
                    [$controller, $route['action']]
                );

                // Apply withMiddleware() only if specified
                if (!empty($withMiddleware)) {
                    $routeDefinition->middleware($withMiddleware);
                }

                // Apply withoutMiddleware() only if specified
                if (!empty($withoutMiddleware)) {
                    $routeDefinition->withoutMiddleware($withoutMiddleware);
                }
            }
        });
    }
}
