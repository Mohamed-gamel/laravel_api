<?php

use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::post('/auth/register', [AuthController::class, 'register'])->name('register');
Route::post('/auth/login', [AuthController::class, 'login'])->name('login');
Route::put('/auth/rest-password', [AuthController::class, 'restPassword'])->name('rest-password');
Route::get('/about', [AuthController::class, 'about'])->name('about');

Route::middleware('auth:sanctum')->group(function (){
    Route::get('/profile', [AuthController::class, 'profile'])->name('get-user');
    Route::get('/home', [AuthController::class, 'home'])->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Route::group(['namespace' => 'App\Http\Controllers\API'], function () {
//     // --------------- Register and Login ----------------//
//     Route::post('register', 'AuthController@register')->name('register');
//     Route::post('login', 'AuthController@login')->name('login');
    
//     // ------------------ Get Data ----------------------//
//     Route::middleware('auth:sanctum')->group(function () {
//         Route::get('get-user', 'AuthController@userInfo')->name('get-user');
//         Route::post('logout', 'AuthController@logOut')->name('logout');
//     });
// });