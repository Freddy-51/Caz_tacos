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
|	https://codeigniter.com/user_guide/general/routing.html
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
$route['save'] = 'welcome/create';
$route['delete_all'] = 'welcome/delete_all';
$route['update_order/(:num)'] = 'welcome/update/$1';
$route['update_product/(:num)'] = 'welcome/updateProd/$1';
$route['update_rol/(:num)'] = 'welcome/updateRo/$1';
$route['update_visible/(:num)'] = 'welcome/updateVisible/$1';
$route['save_update/(:num)'] = 'welcome/save_update/$1';
$route['save_product/(:num)'] = 'welcome/save_product/$1';
$route['save_rol/(:num)'] = 'welcome/save_rol/$1';
$route['delete_order/(:num)'] = 'welcome/delete_order/$1';
$route['delete_rol/(:num)'] = 'welcome/delete_rol/$1';
$route['admin'] = 'welcome/tacos';
$route['product'] = 'welcome/add_product';
$route['rol'] = 'welcome/add_rol';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
