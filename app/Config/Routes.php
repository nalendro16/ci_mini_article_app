<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('/admin', 'Admin::index');
$routes->get('/admin/articles', 'Admin::articles');
$routes->get('/admin/create_article', 'Admin::create_article');
$routes->post('/admin/save_article', 'Admin::save_article'); 
$routes->get('/admin/delete_article/(:num)', 'Admin::delete_article/$1');
$routes->get('/admin/edit_article/(:num)', 'Admin::edit_article/$1');

$routes->get('/feedback', 'Home::feedback');
$routes->post('/feedback/save', 'Home::save_feedback');