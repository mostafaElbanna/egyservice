<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', 'HomeController@index')->middleware('auth');
Route::group(['middleware' =>['web','admin'] ] ,function(){
  #admin
  Route::get('/adminpanal','HomeController@index');
  // Route::get('/adminpanal/clients','HomeController@clients');
   #mainService
Route::resource('/adminpanal/mainService','MainServiceController');
 Route::get('/adminpanal/mainService/{id}/delete','MainServiceController@destroy');
 #secondService
Route::resource('/adminpanal/secondService','SecondServiceController');
Route::get('/adminpanal/secondService/{id}','SecondServiceController@show');
Route::get('/adminpanal/secondService/{id}/create','SecondServiceController@create');
Route::get('/adminpanal/secondService/{id}/delete','SecondServiceController@destroy');

#features
Route::resource('/adminpanal/features','FeaturesController');
Route::get('/adminpanal/features/{id}','FeaturesController@show');
Route::get('/adminpanal/features/{id}/create','FeaturesController@create');
Route::get('/adminpanal/features/{id}/delete','FeaturesController@destroy');
Route::post('/adminpanal/features/{id}/createExist','FeaturesController@createExist');
#featuresSpinnerData
Route::resource('/adminpanal/featuresSpinnerData','FeaturesSpinnerDataController');
Route::get('/adminpanal/featuresSpinnerData/{id}','FeaturesSpinnerDataController@show');
Route::get('/adminpanal/featuresSpinnerData/{id}/create','FeaturesSpinnerDataController@create');
Route::get('/adminpanal/featuresSpinnerData/{id}/delete','FeaturesSpinnerDataController@destroy');
#featuresSpinnerDataSecond
Route::resource('/adminpanal/featuresSpinnerDataSecond','FeaturesSpinnerDataSecondController');
Route::get('/adminpanal/featuresSpinnerDataSecond/{id}','FeaturesSpinnerDataSecondController@show');
Route::get('/adminpanal/featuresSpinnerDataSecond/{id}/create','FeaturesSpinnerDataSecondController@create');
Route::get('/adminpanal/featuresSpinnerDataSecond/{id}/delete','FeaturesSpinnerDataSecondController@destroy');

#clients
Route::resource('/adminpanal/clients','ClientsController');
Route::get('/adminpanal/clients/{id}/delete','ClientsController@destroy');
#phones
Route::resource('/adminpanal/phones','PhonesController');
Route::get('/adminpanal/phones/{id}/delete','PhonesController@destroy');
#orders
Route::resource('/adminpanal/order','OredersController');
Route::get('/adminpanal/order/{id}/delete','OredersController@destroy');
 Route::post('/adminpanal/order/{id}/sent','OredersController@sent');
 Route::post('/adminpanal/order/search','OredersController@search');
Route::get('/adminpanal/order/orderProfile/{id}','OredersController@profile');
Route::get('/adminpanal/statistics','OredersController@statistics');
Route::post('/adminpanal/buYear/statics','OredersController@showThisYear');
  #users
 Route::resource('/adminpanal/users','UserController');
Route::get('/adminpanal/users/{id}/delete','UserController@destroy');
Route::get('/adminpanal/user/profile','UserController@profile');
Route::post('/adminpanal/users/changepassword','UserController@updatepassword');

});
Auth::routes();
