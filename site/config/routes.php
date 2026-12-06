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

$route['default_controller'] = "home";
$route['404_override'] = '';
$route['scaffolding_trigger'] = "";
$route['shop'] = 'home/shop';
// $route['all-music/(:any)/(:any)'] = 'home/all_music_any/$1/$2';
$route['brand/(:any)'] = 'home/brand/$1';
$route['category/(:any)'] = 'home/category/$1';
$route['product/(:any)'] = 'home/product/$1';
$route['cart'] = 'home/cart';
$route['my-account'] = 'home/myaccount';
$route['login'] = 'home/login';
$route['register'] = 'home/register';
$route['checkout'] = 'home/checkout';
$route['profile'] = 'home/profile';
$route['best-selling'] = 'home/best_selling';
$route['lost-password'] = 'home/changepassword';

$route['blog'] = 'home/blog';
$route['contact'] = 'home/contact';
//$route['terms-and-condition'] = 'home/terms';
//$route['privacy-policy'] = 'home/policy';
$route['privacy-policy']	= "home/cms/10";
$route['delivery-information'] 		= "home/cms/11";
$route['terms-conditions']  = "home/cms/12";
$route['refund-policy']  = "home/cms/13";
$route['faq'] = 'home/faq';
$route['about-us'] = 'home/about_us';
$route['logout'] = 'home/logout';
$route['order-tracking'] = 'home/order_tracking';
$route['wishlist'] = 'home/wishlist';

$route['remove-wishlist/(:any)'] = 'account/delete_wishlist/$1';

