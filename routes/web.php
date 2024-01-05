<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;

use App\Http\Controllers\ImageController;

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

Route::get('/', function () {
    return view('welcome');
});



Route::get('/', [UserController::class, 'index']);
Route::post('/register', [UserController::class, 'store']);
Route::get('/get-users', [UserController::class, 'getUsers']);


Route::get('/image', [ImageController::class, 'index']);
Route::post('/post/images', [ImageController::class, 'store']);
