<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', 'HomeController@index');
Route::get('/', [HomeController::class, 'index']);
Route::get('about', [HomeController::class, 'about']);
Route::get('contact', [HomeController::class, 'contact']);
Route::get('privacy', [HomeController::class, 'privacy']);
Route::get('disclaimer', [HomeController::class, 'disclaimer']);
Route::get('refundpolicy', [HomeController::class, 'refundpolicy']);
Route::get('termandcondition', [HomeController::class, 'term']);
Route::get('twowaylist', [HomeController::class, 'twowaylist']);
Route::get('onewaylist', [HomeController::class, 'onewaylist']);
Route::get('carlisting', [HomeController::class, 'carlisting']);
Route::get('carlistings', [HomeController::class, 'carlistings']);
Route::get('terms', [HomeController::class, 'terms']);
Route::post('enquiry', [HomeController::class, 'enquiry']);
Route::get('cardetail/{vehiclename}/{id}', [HomeController::class, 'cardetail']);
Route::post('feedback', [HomeController::class, 'feedback']);
Route::get('/checkout/{vehiclename}/{id}', [HomeController::class, 'checkout'])->name('checkout');
Route::post('/order/{vehiclename}/{id}', [HomeController::class, 'order']);
Route::get('/bookride', [HomeController::class, 'bookyourride']);

// Route::get('about', 'HomeController@about');
// Route::get('contact', 'HomeController@contact');
// Route::get('privacypolicy', 'HomeController@privacy');
// Route::get('disclaimer', 'HomeController@disclaimer');
// Route::get('refundpolicy', 'HomeController@refundpolicy');
// Route::get('termandcondition', 'HomeController@term');
// Route::get('twowaylist', 'HomeController@twowaylist');
// Route::get('onewaylist', 'HomeController@onewaylist');
// Route::get('carlisting', 'HomeController@carlisting');
// Route::get('carlistings', 'HomeController@carlistings');
// Route::get('terms', 'HomeController@terms');
// Route::post('enquiry', 'HomeController@enquiry');
// Route::get('cardetail/{vehiclename}/{id}', 'HomeController@cardetail');
// Route::post('feedback', 'HomeController@feedback');
// Route::get('/checkout/{vehiclename}/{id}', 'HomeController@checkout')->name('checkout');
// Route::post('order/{vehiclename}/{id}','HomeController@order');
// Route::get('/bookride','HomeController@bookyourride');

Auth::routes();

// Route::get('/adminDash', [App\Http\Controllers\Auth\HomeController::class,'index'])->name('adminDash')->middleware('');

//user
Route::group(['middleware'=>['isAdmin']],function(){
Route::get('/home', [App\Http\Controllers\UserController::class, 'index'])->name('home');
Route::get('/EditProfile', [App\Http\Controllers\UserController::class, 'editProfile'])->name('EditProfile');

Route::post('updateProfile', [App\Http\Controllers\UserController::class, 'update'])->name('updateProfile');

Route::get('/book', [App\Http\Controllers\UserController::class, 'book'])->name('book');
Route::get('/Editbook/{id}', [App\Http\Controllers\UserController::class, 'editBook'])->name('Editbook');
Route::post('/updateEdit/{id}', [App\Http\Controllers\UserController::class, 'updateBook'])->name('updateEdit');

Route::get('/View/{id}', [App\Http\Controllers\UserController::class, 'viewBook'])->name('View');

Route::get('/refundstatus', [App\Http\Controllers\UserController::class, 'refundstatus'])->name('refundstatus');


});
Route::get('/resets', 'UserController@resets')->name('resets');
Route::post('/confirmOtp', 'UserController@confirmOtp')->name('confirmOtp');

Route::post('/password/reset/link', 'ForgotPasswordController@sendResetLinkToMobile')->name('password.reset.link');
//Route::post('/password/reset/link', 'UserController@sendResetLinkToMobile')->name('password.reset.link');

Route::get('/paytm','PaytmController@initiate')->name('paytm');
Route::post('/payment','PaytmController@pay')->name('make.payment');
Route::post('/payment/status', 'PaytmController@paymentCallback')->name('status');


// Route::get('/clear', function() {
//     $run = Artisan::call('cache:clear');

//     return 'Cache cleared successfully';
// });