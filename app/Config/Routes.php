<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public portal routes
$routes->get('/', 'Home::index');
$routes->get('index.php', 'Home::index');

$routes->get('article/(:segment)', 'Articles::view/$1');
$routes->get('article', 'Articles::view');
$routes->get('article.php', 'Articles::view');

$routes->get('category/(:segment)', 'Categories::view/$1');
$routes->get('category', 'Categories::view');
$routes->get('category.php', 'Categories::view');

$routes->get('search', 'Search::index');
$routes->get('search.php', 'Search::index');

$routes->get('about', 'About::index');
$routes->get('about.php', 'About::index');

$routes->get('contact', 'Contact::index');
$routes->get('contact.php', 'Contact::index');

// Reader authentication
$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->match(['get', 'post'], 'login.php', 'Auth::login');

$routes->match(['get', 'post'], 'signup', 'Auth::signup');
$routes->match(['get', 'post'], 'signup.php', 'Auth::signup');

$routes->post('logout', 'Auth::logout');
$routes->post('logout.php', 'Auth::logout');

// Admin authentication (open to public/guests)
$routes->match(['get', 'post'], 'admin/login', 'Admin\Auth::login');
$routes->match(['get', 'post'], 'admin/login.php', 'Admin\Auth::login');
$routes->post('admin/logout', 'Admin\Auth::logout');
$routes->post('admin/logout.php', 'Admin\Auth::logout');

// Protected Admin group
$routes->group('admin', ['filter' => 'adminauth'], static function ($routes) {
    $routes->get('/', 'Admin\Articles::index');
    $routes->get('index.php', 'Admin\Articles::index');
    $routes->get('articles', 'Admin\Articles::index');

    $routes->match(['get', 'post'], 'article_form', 'Admin\Articles::form');
    $routes->match(['get', 'post'], 'article_form.php', 'Admin\Articles::form');

    $routes->post('article_toggle', 'Admin\Articles::toggle');
    $routes->post('article_toggle.php', 'Admin\Articles::toggle');

    $routes->post('article_delete', 'Admin\Articles::delete');
    $routes->post('article_delete.php', 'Admin\Articles::delete');

    $routes->match(['get', 'post'], 'categories', 'Admin\Categories::index', ['filter' => 'adminauth:editor,admin']);
    $routes->match(['get', 'post'], 'categories.php', 'Admin\Categories::index', ['filter' => 'adminauth:editor,admin']);
    $routes->match(['get', 'post'], 'comments', 'Admin\Comments::index', ['filter' => 'adminauth:editor,admin']);
    $routes->match(['get', 'post'], 'users', 'Admin\Users::index', ['filter' => 'adminauth:admin']);
});

// Reader comments and the jQuery client page
$routes->post('article/(:segment)/comments', 'Comments::store/$1');
$routes->get('feed', 'Feed::index');

// REST API, version 1
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api\V1', 'filter' => 'cors'], static function ($routes) {
    $routes->options('(:any)', static fn () => service('response')->setStatusCode(204));
    $routes->post('login', 'Auth::login');
    $routes->get('categories', 'Categories::index');
    $routes->get('articles', 'Articles::index');
    $routes->get('articles/(:segment)', 'Articles::show/$1');
    $routes->get('articles/(:segment)/comments', 'Comments::index/$1');

    // These need a Bearer token
    $routes->post('logout', 'Auth::logout', ['filter' => 'apiauth']);
    $routes->post('articles', 'Articles::create', ['filter' => 'apiauth']);
    $routes->put('articles/(:num)', 'Articles::update/$1', ['filter' => 'apiauth']);
    $routes->delete('articles/(:num)', 'Articles::delete/$1', ['filter' => 'apiauth']);
    $routes->post('articles/(:segment)/comments', 'Comments::create/$1', ['filter' => 'apiauth']);
});
