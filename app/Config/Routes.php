<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('APIController');
$routes->setDefaultController('Home');
$routes->setDefaultController('CommonAdminstration');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');
$routes->get('/songs', 'Home::songs');
$routes->get('/test', 'Home::test');
$routes->get('/getsongtitle/(:any)', 'Home::getsongtitle/$1');
$routes->get('/loadsong/(:any)', 'Home::loadsong/$1');
$routes->get('/test', 'Home::loadsong/$1');


//registration
$routes->get('/registration', 'Home::registration');
$routes->post('/submit_registration', 'Home::submit_registration');

$routes->get('/login', 'Home::login');

$routes->post('/login', 'Home::userlogin');
$routes->get('/logout', 'Home::logout');
$routes->post('/public_page/savecontact', 'Home::savecontact');
$routes->post('/submit_comment', 'Home::submit_comment');
$routes->get('/dashboard', 'Home::dashboard',['filter' => 'authGuard']);
$routes->get('/password_change', 'Home::password_change',['filter' => 'authGuard']);
$routes->get('/validate_password/(:any)', 'Home::validate_password/$1',['filter' => 'authGuard']);
$routes->post('/update_user_password', 'Home::update_user_password',['filter' => 'authGuard']);
$routes->get('/profile', 'Home::profile',['filter' => 'authGuard']);


//apis
$routes->get('/getmaster/(:any)', 'APIController::getmaster/$1');
$routes->post('/createdata', 'APIController::createdata');
//administration routes
$routes->get('/admininistration/abouts', 'CommonAdminstration::abouts',['filter' => 'authGuard']);
$routes->post('/admininistration/update_abouts', 'CommonAdminstration::update_abouts',['filter' => 'authGuard']);

$routes->get('/admininistration/organization', 'CommonAdminstration::organization',['filter' => 'authGuard']);
$routes->post('/admininistration/update_organization', 'CommonAdminstration::update_organization',['filter' => 'authGuard']);
$routes->post('/admininistration/delete_message', 'CommonAdminstration::delete_message',['filter' => 'authGuard']);

$routes->get('/admininistration/manage_menu', 'CommonAdminstration::manage_menu',['filter' => 'authGuard']);
$routes->get('/admininistration/update_menu_page/(:num)', 'CommonAdminstration::update_menu_page/$1',['filter' => 'authGuard']);
$routes->post('/admininistration/update_menu', 'CommonAdminstration::update_menu',['filter' => 'authGuard']);
$routes->post('/admininistration/delete_menu', 'CommonAdminstration::delete_menu',['filter' => 'authGuard']);

$routes->get('/admininistration/manage_submenu', 'CommonAdminstration::manage_submenu',['filter' => 'authGuard']);
$routes->get('/admininistration/update_submenu_page/(:num)', 'CommonAdminstration::update_submenu_page/$1',['filter' => 'authGuard']);
$routes->post('/admininistration/update_submenu', 'CommonAdminstration::update_submenu',['filter' => 'authGuard']);
$routes->post('/admininistration/delete_submenu', 'CommonAdminstration::delete_submenu',['filter' => 'authGuard']);

$routes->get('/admininistration/update_slider_type/(:alpha)', 'CommonAdminstration::update_slider_type/$1',['filter' => 'authGuard']);
$routes->get('/admininistration/manage_sliders', 'CommonAdminstration::manage_sliders',['filter' => 'authGuard']);
$routes->post('/admininistration/update_sliders', 'CommonAdminstration::update_sliders',['filter' => 'authGuard']);
$routes->post('/admininistration/delete_sliders', 'CommonAdminstration::delete_sliders',['filter' => 'authGuard']);

$routes->get('/admininistration/loadcontact', 'CommonAdminstration::loadcontact',['filter' => 'authGuard']);
$routes->get('/admininistration/manage_files', 'CommonAdminstration::manage_files',['filter' => 'authGuard']);
$routes->post('/admininistration/update_files', 'CommonAdminstration::update_files',['filter' => 'authGuard']);
$routes->post('/admininistration/delete_files', 'CommonAdminstration::delete_files',['filter' => 'authGuard']);
 
$routes->get('/admininistration/manage_pages', 'CommonAdminstration::manage_pages',['filter' => 'authGuard']);
$routes->post('/admininistration/update_pages', 'CommonAdminstration::update_pages',['filter' => 'authGuard']);
$routes->post('/admininistration/delete_pages', 'CommonAdminstration::delete_pages',['filter' => 'authGuard']);
$routes->get('/admininistration/edit_pages/(:num)', 'CommonAdminstration::edit_pages/$1',['filter' => 'authGuard']);
$routes->post('/admininistration/response_message', 'CommonAdminstration::response_message',['filter' => 'authGuard']);

$routes->get('/admininistration/manage_songs', 'CommonAdminstration::manage_songs',['filter' => 'authGuard']);
$routes->post('/admininistration/update_songs', 'CommonAdminstration::update_songs',['filter' => 'authGuard']);
$routes->post('/admininistration/delete_songs', 'CommonAdminstration::delete_songs',['filter' => 'authGuard']);
$routes->get('/admininistration/edit_songs/(:num)', 'CommonAdminstration::edit_songs/$1',['filter' => 'authGuard']);
$routes->get('/admininistration/loadcomment', 'CommonAdminstration::loadcomment',['filter' => 'authGuard']);
$routes->post('/admininistration/delete_commentsonsont', 'CommonAdminstration::delete_commentsonsont',['filter' => 'authGuard']);


$routes->get('/admininistration/get_registration_details', 'CommonAdminstration::get_registration_details',['filter' => 'authGuard']);
$routes->post('/admininistration/delete_registration', 'CommonAdminstration::delete_registration',['filter' => 'authGuard']);

if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
