<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RoleController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\SupplierController;

/**
 * Public routes
 */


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
    Route::post('/users', [UserController::class, 'create']);
    Route::patch('/users/{user}', [UserController::class, 'update']);
    Route::delete('/users/{user}', [UserController::class, 'delete']);


    /**
     * Ruta de provedores
     */
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('providers');
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show']);
    Route::post('/suppliers', [SupplierController::class, 'create']);
    Route::patch('/suppliers/{supplier}', [SupplierController::class, 'update']);
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'delete']);


    /**
     * Rutas de categorias
     */
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::post('/categories', [CategoryController::class, 'create']);
    Route::patch('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'delete']);


    /**
     * Rutas de productos
     */
    Route::get('/products', [ProductController::class, 'index'])->name('products');







    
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
