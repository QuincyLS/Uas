<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// ----- Halaman (Front-End HTML) -----
$routes->get('/', 'Pages::index');
$routes->get('login', 'Pages::login');
$routes->get('register', 'Pages::register');
$routes->get('dashboard', 'Pages::dashboard');

// ----- REST API (Back-End, dikonsumsi lewat fetch() di front-end) -----
$routes->group('api', function ($routes) {
    $routes->post('register', 'Api\Auth::register');
    $routes->post('login', 'Api\Auth::login');
    $routes->post('logout', 'Api\Auth::logout');
    $routes->get('me', 'Api\Auth::me');

    $routes->group('todos', ['filter' => 'authApi'], function ($routes) {
        $routes->get('/', 'Api\Todo::index');
        $routes->post('/', 'Api\Todo::create');
        $routes->put('(:num)', 'Api\Todo::update/$1');
        $routes->patch('(:num)/toggle', 'Api\Todo::toggle/$1');
        $routes->delete('(:num)', 'Api\Todo::delete/$1');
    });
});