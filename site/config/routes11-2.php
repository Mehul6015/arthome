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
$route['all-music'] = 'home/all_music';
$route['all-music/(:any)/(:any)'] = 'home/all_music_any/$1/$2';
$route['all-genre'] = 'home/all_genre';
$route['all-artist'] = 'home/all_artist';
$route['sos-detail/(:any)'] = 'home/sos_detail/$1';
$route['shopping-cart'] = 'home/shopping_cart';
$route['checkout'] = 'home/checkout';
$route['login'] = 'home/login';
$route['register'] = 'home/register';
$route['home'] = 'home/homes';
$route['profile'] = 'home/profile';
$route['editprofile'] = 'home/editprofile';
$route['changepassword'] = 'home/changepassword';
$route['forgot-password'] = 'home/forgot_password';
$route['artist-tracks'] = 'home/artist_tracks';
$route['add-new-track'] = 'home/add_new_track';
$route['videos'] = 'home/videos';
$route['blog'] = 'home/blog';
$route['contact'] = 'home/contact';
$route['terms-and-condition'] = 'home/terms';
$route['privacy-policy'] = 'home/policy';
$route['faq'] = 'home/faq';
$route['about-us'] = 'home/about_us';
$route['logout'] = 'home/logout';
$route['orders'] = 'home/orders';
$route['orderdetail/(:any)'] = 'home/orderdetail/$1';
$route['payment'] = 'home/payment';
$route['withdrawl'] = 'home/withdrawl';
$route['social'] = 'home/social';
$route['wishlist'] = 'home/wishlist';
$route['update-track/(:any)'] = 'account/update_track/$1';
$route['order-received'] = 'account/order_received';

