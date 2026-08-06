<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('login', 'AuthController@showLoginForm')->name('login');
Route::post('login', 'AuthController@login')->middleware('throttle:5,1');
Route::get('register', 'AuthController@showRegisterForm')->name('register');
Route::post('register', 'AuthController@register')->middleware('throttle:3,1');
Route::post('logout', 'AuthController@logout')->name('logout');


// Protected Routes (Karyawan & Task Management)
Route::group(['middleware' => ['auth']], function () {
    Route::get('karyawan/data', 'KaryawanController@data')->name('karyawan.data');
    Route::post('karyawan/{id}/restore', 'KaryawanController@restore')->name('karyawan.restore');
    Route::get('karyawan/export-excel', 'KaryawanController@exportExcel')->name('karyawan.export-excel');
    Route::get('karyawan/export-pdf', 'KaryawanController@exportPdf')->name('karyawan.export-pdf');
    Route::resource('karyawan', 'KaryawanController');

    // Task Management Routes
    Route::resource('task', 'TaskController');



    // Laravel Log Viewer Route
    Route::get('logs', ['uses' => '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index', 'namespace' => ''])->name('logs.index');
});
