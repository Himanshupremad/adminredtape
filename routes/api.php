<?php

use App\Http\Controllers\curdController;
use App\Http\Controllers\frontend\registerController;
use App\Http\Controllers\userAuthControler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('test', function () {
    return ['/anil' => 'anil', 'chanel' => 'code step by step'];
});



route::get('registers', [registerController::class, 'listpage']);

Route::post('api-register', [registerController::class, 'register']);

// Route::group(['middleware' => "auth:sanctum"], function () {
    Route::put('update-register', [registerController::class, 'updateregister']);

    Route::delete('delete-register/{id}', [registerController::class, 'deleteRegister']);

    Route::get('search-register/{name}', [registerController::class, 'searchRegister']);

    Route::post('validate-register', [registerController::class, 'register'])->name('register');

    Route::resource('curd', curdController::class);
// });


Route::post('signup', [userAuthControler::class, 'signup']);
Route::post('login', [userAuthControler::class, 'login']);
