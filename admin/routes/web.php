<?php

use App\Controllers\HomeController;
use App\Controllers\LoginController;
use App\Controllers\UserController;
use App\Controllers\ActivityController;


/**
 * ================================================================
 * Login 
 * ---------------------------------------------------------------
 * File      : LoginController.php
 * Module    : Faculty
 * Protected by : Guest and Throttle
 * ================================================================
 */



$r->addRoute('GET', '/login', [
    'middleware' => ['guest','throttle'],
    'uses' => [LoginController::class, 'index']
]);


$r->post('/login',[LoginController::class, 'login']);


/**
 * ================================================================
 * Home or Dashboard
 * ---------------------------------------------------------------
 * File      : HomeController.php
 * Module    : Faculty
 * Protected by : Auth
 * ================================================================
 */

$r->addRoute('GET', '/home', [
    'middleware' => ['auth'],
    'uses' => [HomeController::class, 'index']
]);

$r->addRoute('GET', '/logout', [
    'middleware' => ['auth'],
    'uses' => [LoginController::class, 'logout']
]);

// routes for users

$r->addRoute('GET', '/users', [
    'middleware' => ['auth'],
    'uses' => [UserController::class, 'index']
]);

$r->addRoute('POST', '/users/store', [
    'middleware' => ['auth'],
    'uses' => [UserController::class, 'store']
]);


$r->addRoute('POST', '/users/update/{id:\d+}', function ($id) {
    (new UserController())->update((int)$id);
});

$r->addRoute('POST', '/users/delete/{id:\d+}', function ($id) {
    (new UserController())->delete((int)$id);
});


// routes for activity 

$r->addRoute('GET', '/settings/activity', [
    'middleware' => ['auth'],
    'uses' => [ActivityController::class, 'index']
]);

$r->addRoute('GET', '/activity/pdf', [
    'middleware' => ['auth'],
    'uses' => [ActivityController::class, 'activityPDF']
]);

$r->addRoute('GET', '/activity/excel', [
    'middleware' => ['auth'],
    'uses' => [ActivityController::class, 'activityExcel']
]);

$r->addRoute('GET', '/activivty/csv', [
    'middleware' => ['auth'],
    'uses' => [ActivityController::class, 'activityCSV']
]);

$r->addRoute('GET', '/activity/all', [
    'middleware' => ['auth'],
    'uses' => [ActivityController::class, 'allActivity']
]);

$r->addRoute('GET', '/activity/{id:\d+}', [
    'middleware' => ['auth'],
    'uses' => [ActivityController::class, 'show']
]);

$r->addRoute('POST', '/activity/delete', [
    'middleware' => ['auth'],
    'uses' => [ActivityController::class, 'destroy']
]);

$r->addRoute('GET', '/activity/api', [
    'middleware' => ['auth'],
    'uses' => [ActivityController::class, 'allActivityWithoutPagination']
]);
