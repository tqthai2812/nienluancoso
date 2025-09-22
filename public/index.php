<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../bootstrap.php';

define('APPNAME', 'SmartPhone');

use App\Models\Brand;

session_start();

$BrandModel = new Brand(PDO());
$brands = $BrandModel->all();
$_SESSION['brands'] = $brands;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$router = new \Bramus\Router\Router();

// Auth routes
$router->post('/logout', '\App\Controllers\Auth\LoginController@destroy');
$router->get('/register', '\App\Controllers\Auth\RegisterController@create');
$router->post('/register', '\App\Controllers\Auth\RegisterController@store');
$router->get('/login', '\App\Controllers\Auth\LoginController@create');
$router->post('/login', '\App\Controllers\Auth\LoginController@store');

// User routes
$router->get('/', '\App\Controllers\User\UserController@index');
$router->get('/home', '\App\Controllers\User\UserController@index');
$router->get('/product/{id:[0-9]+}', 'App\Controllers\User\UserController@product');
$router->get('/phone/{brand}', '\App\Controllers\User\UserController@productbrand');
$router->get('/cart', '\App\Controllers\User\UserController@cart');
$router->get('/search', '\App\Controllers\User\UserController@search');
$router->get('/user/info', '\App\Controllers\User\UserController@info');
$router->set404('\App\Controllers\User\Controller@sendNotFound');

//admin
$router->get('/admin/products', 'App\Controllers\Admin\SmartphonesController@index');
$router->get('/admin/user', 'App\Controllers\Admin\AdminController@users');
$router->get('/admin/create', '\App\Controllers\Admin\SmartphonesController@create');
$router->post('/admin', '\App\Controllers\Admin\SmartphonesController@store');
$router->get('/admin/edit/(\d+)', '\App\Controllers\Admin\SmartphonesController@edit');
$router->post('/admin/(\d+)', '\App\Controllers\Admin\SmartphonesController@update');
$router->post('/admin/delete/(\d+)', '\App\Controllers\Admin\SmartphonesController@destroy');
// Admin brand routes
$router->get('/admin/brands', '\App\Controllers\Admin\BrandsController@index');
$router->get('/admin/brands/create', '\App\Controllers\Admin\BrandsController@create');
$router->post('/admin/brands/store', '\App\Controllers\Admin\BrandsController@store');
$router->get('/admin/brands/edit/(\d+)', '\App\Controllers\Admin\BrandsController@edit');
$router->post('/admin/brands/update/(\d+)', '\App\Controllers\Admin\BrandsController@update');
$router->post('/admin/brands/delete/(\d+)', '\App\Controllers\Admin\BrandsController@destroy');

$router->before('GET|POST', '/admin/.*', function() {
    if (!AUTHGUARD()->isAdmin()) {
        $_SESSION['error_Mess'] = 'Bạn không có quyền truy cập!';
        redirect('/home');
        exit;
    }
});

$router->run();
