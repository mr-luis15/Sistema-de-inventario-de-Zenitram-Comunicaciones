<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Middleware\EnsureUserIsAdmin;


/**
 * Public routes
 */

//Route::get('/', [HomeController::class, 'index'])->name('home');


Route::view('/', 'public.home')->name('home');

Route::view('/conact', 'public.contact')->name('contact');

Route::view('/about', 'public.about')->name('about');




/**
 * Login routes
 */
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);


/**
 * Register routes
 */
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'create'])->name('register-data');



/**
 * Admin routes
 */
Route::middleware('auth', 'IsAdmin', 'isActive')->group(function () {

    /**
     * Rutas de navegacion
     */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'profile'])->withoutMiddleware(EnsureUserIsAdmin::class)->name('profile');
    Route::post('/profile', [ProfileController::class, 'changePassword']);




    /**
     * Rutas de usuarios
     */
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::post('/users', [UserController::class, 'create'])->name('create.user');
    Route::delete('/users/{user}', [UserController::class, 'delete']);



    
    /**
     * Rutas para correos electronicos
     */
    Route::get('email', [EmailController::class, 'email'])->name('email');
    Route::get('email/{user}', [EmailController::class, 'userEmail'])->name('user.email');

});









/**
 * EJEMPLOS DE MANEJO DE RUTAS E INFORMACION
 */


/*
Route::get('/set-session', function () {
    session(['my_test_key' => 'Hello from session!']);
    return 'Data saved to session. Now refresh the page or visit another route.';
});

Route::get('/get-session', function () {
    return session('my_test_key', 'No data found in session.');
});
*/
