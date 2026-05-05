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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'CustomerController@index');
Route::get('/laundry/create', 'CustomerController@create');
Route::get('/laundry/{customer}', 'CustomerController@show');

Route::POST('/laundry', 'CustomerController@store');
Route::delete('/laundry/{customer}', 'CustomerController@destroy');

Route::get('/{customer}/edit', 'CustomerController@edit');
Route::put('/laundry/{customer}', 'CustomerController@update');


