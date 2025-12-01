<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('ac_opening_slip/(:any)', 'Home::ac_opening_slip/$1');

$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes){

	$routes->group('user', function($routes){
		$routes->post('register', 'User::signup');
		$routes->post('login', 'User::login');
		$routes->post('forget-password', 'User::forget_pass');
		$routes->get('details/(:any)', 'User::get_data/$1');
		$routes->post('update/(:any)', 'User::update_profile/$1');
		$routes->post('change-password/(:any)', 'User::change_password/$1');
		$routes->post('update-cash/(:any)', 'User::update_cash/$1');
	});

	$routes->group('transactions', function($routes){
		$routes->get('all/(:any)', 'Transactions::view_all/$1');
		$routes->post('add/(:any)', 'Transactions::add/$1');
		$routes->match(['get','post'], 'edit/(:any)', 'Transactions::edit/$1');
		$routes->post('search/(:any)', 'Transactions::search/$1');
		$routes->match(['get','post'], 'report/(:any)', 'Transactions::report/$1');
		$routes->post('send_email/(:any)', 'Transactions::send_email/$1');
		$routes->match(['get','post'], 'monthly_report/(:any)', 'Transactions::monthly_report/$1');
		$routes->match(['get','post'], 'previous_monthly_report/(:any)', 'Transactions::previous_monthly_report/$1');
		$routes->get('delete-record/(:any)', 'Transactions::delete_record/$1');
		$routes->get('six_month_report/(:any)', 'Transactions::six_month_report/$1');
		// ac
		$routes->get('newacs/(:any)', 'Transactions::newacs/$1');
		$routes->get('generated_acs/(:any)', 'Transactions::generated_acs/$1');
		$routes->get('informed_acs/(:any)', 'Transactions::informed_acs/$1');
		$routes->get('delivered_acs/(:any)', 'Transactions::delivered_acs/$1');
		// insurance
		$routes->get('apy_list/(:any)', 'Transactions::apy_list/$1');
		$routes->get('pmsby_list/(:any)', 'Transactions::pmsby_list/$1');
		$routes->get('pmjby_list/(:any)', 'Transactions::pmjby_list/$1');
	});  
	
});

