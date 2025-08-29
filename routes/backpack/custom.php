<?php

use Illuminate\Support\Facades\Route;

// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\Base.
// Routes you generate using Backpack\Generators will be placed here.
Route::get('/admin/', function () {
    return redirect()->guest(backpack_url('login'));
});

Route::group([
    'prefix' => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
    'namespace' => 'App\Http\Controllers\Admin',
], function () { // custom admin routes
    Route::crud('user', 'UserCrudController');
    Route::crud('country', 'CountryCrudController');
    Route::crud('city', 'CityCrudController');
    Route::crud('state', 'StateCrudController');
    Route::crud('location', 'LocationCrudController');
    Route::crud('slider', 'SliderCrudController');
    Route::crud('vehicle', 'VehicleCrudController');
    Route::get('vehicle/booked_vehicle', 'VehicleCrudController@booked_vehicles');
    Route::get('vehicle/oneway', 'VehicleCrudController@oneway');
    Route::get('vehicle/twoway', 'VehicleCrudController@twoway');
    Route::crud('vehicle-type', 'VehicleTypeCrudController');
    Route::crud('orders', 'OnewayCrudController');
    Route::crud('twoway', 'TwowayCrudController');
    Route::crud('coupon', 'CouponCrudController');
    Route::crud('popup', 'PopupCrudController');
    Route::crud('enquiry', 'EnquiryCrudController');
    Route::crud('bookingdetail', 'BookingdetailCrudController');
     Route::get('dashboard', 'AdminController@dashboard');
    Route::crud('generalsetting', 'GeneralsettingCrudController');
    Route::get('bookingdetail/awaitedrequest/{id}', 'BookingdetailCrudController@accept');
    
    // Route::get('bookingdetail/custom-action/{id}', 'BookingdetailCrudController@customAction');
    
    Route::get('bookingdetail/custom-action/{id}', 'BookingdetailCrudController@customAction');



    Route::crud('settlement', 'SettlementCrudController');
    
    Route::get('settlement/viewsettlement/{id}', 'SettlementCrudController@viewsettlement');
    
    Route::get('settlement/updatesettlement/{id}', 'SettlementCrudController@storesettlement');
    
    Route::post('settlement/savesettlement/{id}','SettlementCrudController@store');
    Route::get('settlement/generate-pdf/{id}', 'SettlementCrudController@generatePDF'); 
    Route::crud('terms', 'TermsCrudController');
    Route::get('viewavaibility' , 'ViewController@viewavaibility');
   Route::get('viewvehicleavaibility/{id}', 'ViewController@viewvehicleavaibility');
   Route::post('changeavailibility/{id}', 'ViewController@changeavailibility');
   Route::get('viewdate/{id}', 'ViewController@viewdate');
    Route::post('changedate/{id}', 'ViewController@changedate');
        Route::post('vehicleAvailitiesDateStore/{id}', 'ViewController@vehicleAvailitiesDateStore');


}); // this should be the absolute last line of this file