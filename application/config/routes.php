<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'welcome';
$route['reachus'] = 'reachus';
$route['pay-online'] = 'pay_online';
$route['pay-online-form'] = 'pay_online';
$route['courses/(:any)'] = 'courses/detail/$1';
$route['verify'] = 'verify/index';
$route['verify/(:any)'] = 'verify/index/$1';

/* Shop Section Routes */
$route['shop/(:any)'] = 'shop/index/$1';
$route['shop'] = 'shop/index';

/* Free Resources Routes */
$route['articles'] = 'articles/index';
$route['articles/(:any)'] = 'articles/view/$1';
$route['blogs'] = 'blogs/index';
$route['blogs/(:any)'] = 'blogs/view/$1';
$route['career-facts'] = 'career_facts/index';
$route['career-facts/(:any)'] = 'career_facts/view/$1';
$route['career_facts'] = 'career_facts/index';
$route['career_facts/(:any)'] = 'career_facts/view/$1';
$route['resources'] = 'resources/index';
$route['resources/download/(:any)/(:any)'] = 'resources/download/$1/$2';
$route['resources/(:any)'] = 'resources/category/$1';

/* Gallery Routes */
$route['gallery'] = 'gallery/index';
$route['galary'] = 'gallery/index';

/* Superadmin Routes */
$route['superadmin'] = 'superadmin/index';
$route['superadmin/login'] = 'superadmin/login';
$route['superadmin/authenticate'] = 'superadmin/authenticate';
$route['superadmin/dashboard'] = 'superadmin/dashboard';
$route['superadmin/users'] = 'superadmin/users';
$route['superadmin/logs'] = 'superadmin/logs';
$route['superadmin/clear_logs'] = 'superadmin/clear_logs';
$route['superadmin/website_access'] = 'superadmin/website_access';
$route['superadmin/toggle_maintenance'] = 'superadmin/toggle_maintenance';
$route['superadmin/update_maintenance_message'] = 'superadmin/update_maintenance_message';
$route['superadmin/logout'] = 'superadmin/logout';

/* Coupon & Cart Routes */
$route['cart/apply_coupon'] = 'cart/apply_coupon';
$route['cart/remove_coupon'] = 'cart/remove_coupon';
$route['admin/coupons'] = 'admin/coupons';
$route['admin/add_coupon'] = 'admin/add_coupon';
$route['admin/save_coupon'] = 'admin/save_coupon';
$route['admin/edit_coupon/(:num)'] = 'admin/edit_coupon/$1';
$route['admin/update_coupon/(:num)'] = 'admin/update_coupon/$1';
$route['admin/delete_coupon/(:num)'] = 'admin/delete_coupon/$1';
$route['admin/toggle_coupon_status/(:num)'] = 'admin/toggle_coupon_status/$1';

$route['404_override'] = 'errors/page_missing';
$route['translate_uri_dashes'] = FALSE;
