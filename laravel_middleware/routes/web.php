<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function(){
    return redirect()->route('loginForm');
});


Route::controller(AuthController::class)->group(function(){
    Route::get('/register', 'registerForm')->name('registerForm');
    Route::post('/register', 'register')->name('register');    
    Route::get('/login', 'loginForm')->name('loginForm');
    Route::post('/login', 'login')->name('login');
    Route::get('/logout', 'logout')->name('logout');
});

Route::prefix('/admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('backend.dashboard');
        })->name('dashboard');

    });

Route::prefix('/client')
    ->name('client.')
    ->middleware(['auth', 'role:client'])
    ->group(function () {

        Route::get('/', function () {
            return view('frontend.index');
        })->name('index');

    });