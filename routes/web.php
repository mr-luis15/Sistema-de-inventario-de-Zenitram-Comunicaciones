<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\SuscriptionController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Controllers\SupplierController;
use App\Models\Service;

// Public routes
Route::view('/', 'public.home')->name('home');
Route::view('/conact', 'public.contact')->name('contact');
Route::view('/about', 'public.about')->name('about');




// Login routes
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);




// User register routes
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'create'])->name('register-data');







// Default routes
Route::middleware('auth', 'active')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'profile'])->withoutMiddleware(EnsureUserIsAdmin::class)->name('profile');
    Route::post('/profile', [ProfileController::class, 'changePassword']);
});






// Admin routes
Route::middleware('auth', 'admin', 'active')->group(function () {


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users routes
    Route::get('/users', [UserController::class, 'index'])->name('users');
    
    Route::get('/users/list', [UserController::class, 'list']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::post('/users', [UserController::class, 'create']);
    Route::put('/users/{user}', [UserController::class, 'update']);
    Route::delete('/users/{user}', [UserController::class, 'delete']);
    Route::get('/users/client/{client}', [UserController::class, 'client']);
    Route::get('/users/clients/list', [UserController::class, 'clients']);
    Route::get('/users/clients/noService/list', [UserController::class, 'clientsWithoutServices']);
    Route::get('/users/clients/service/list', [UserController::class, 'clientsWithServices']);
    Route::get('/users/collaborators/list', [UserController::class, 'collaborators']);




    // Suppliers routes
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers');
    Route::get('/suppliers/list', [SupplierController::class, 'list']);
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show']);
    Route::post('/suppliers', [SupplierController::class, 'create']);
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update']);
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'delete']);




    // Categories routes
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
    Route::get('/categories/list', [CategoryController::class, 'list']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::post('/categories', [CategoryController::class, 'create']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'delete']);




    // Products routes
    Route::get('/products', [ProductController::class, 'index'])->name('products');
    Route::get('/products/list', [ProductController::class, 'list']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::post('/products', [ProductController::class, 'create']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'delete']);




    // Plans routes
    Route::get('/plans', [PlanController::class, 'index'])->name('plans');
    Route::get('/plans/list', [PlanController::class, 'list']);
    Route::get('/plans/{plan}', [PlanController::class, 'show']);
    Route::post('/plans', [PlanController::class, 'create']);
    Route::delete('/plans/{plan}', [PlanController::class, 'delete']);
    Route::put('/plans/{plan}', [PlanController::class, 'update']);





    // Subscriptions routes
    Route::get('/suscriptions', [SuscriptionController::class, 'index'])->name('subscriptions');
    Route::get('/suscriptions/{suscription}', [SuscriptionController::class, 'show']);
    Route::get('/suscriptions/list', [SuscriptionController::class, 'list']);
    Route::post('/suscriptions', [SuscriptionController::class, 'create']);
    Route::delete('/suscriptions/{suscription}', [SuscriptionController::class, 'delete']);
    Route::put('/suscriptions/{suscription}', [SuscriptionController::class, 'update']);




    // Services routes
    Route::get('/services', [ServiceController::class, 'index'])->name('services');
    Route::get('/services/list', [ServiceController::class, 'list']);
    Route::get('/services/{service}', [ServiceController::class, 'show']);
    Route::post('/services', [ServiceController::class, 'store']);
    Route::delete('/services/{service}', [ServiceController::class, 'delete']);




    // Orders routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store']);
    Route::delete('/orders/{order}', [OrderController::class, 'delete']);
    Route::get('/orders/{order}', [OrderController::class, 'order'])->name('order');
    Route::patch('/orders/{order}', [OrderController::class, 'changeStatus']);
    Route::put('/orders/{order}', [OrderController::class, 'update']);
    Route::get('/orders/edit/{order}', [OrderController::class, 'edit'])->name('edit.order');




    // Sales routes
    Route::get('/sales', [SaleController::class, 'index'])->name('sales');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store']);
    Route::delete('/sales/{sale}', [SaleController::class, 'delete']);
    Route::get('/sales/{sale}', [SaleController::class, 'show']);
    Route::put('/sales/{sale}', [SaleController::class, 'update']);
    Route::get('/sales/sale/{sale}', [SaleController::class, 'sale'])->name('sale');
    Route::get('/sales/by-order/{order}', [SaleController::class, 'getSaleByOrder'])->name('sale.by.order');
    Route::get('/sales/invoice/{sale}', [SaleController::class, 'getInvoiceData']);




    // Inventory routes
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory');
    Route::post('/inventory/export-pdf', [ReportController::class, 'generateSalesPDF'])->name('export-PDF');



    // Returns routes
    Route::get('/returns', [ReturnController::class, 'index'])->name('returns');
    Route::get('/returns/create', [ReturnController::class, 'create'])->name('create.return');
    Route::get('/returns/{return}', [ReturnController::class, 'info'])->name('return.info');
    Route::post('/returns', [ReturnController::class, 'store']);
    Route::get('/returns/return/{return}', [ReturnController::class, 'info'])->name('return.info');
    Route::get('/returns/edit/{return}', [ReturnController::class, 'edit'])->name('return.edit');
    Route::patch('/returns/{return}', [ReturnController::class, 'modifyStatus']);



    // Mail routes
    Route::get('email/users', [EmailController::class, 'usersEmail'])->name('users.email');
    Route::get('email/suppliers', [EmailController::class, 'suppliersEmail'])->name('suppliers.email');
});




Route::middleware('auth', 'admin_or_collaborator', 'active')->group(function () {
    Route::get('/services/{service}/info', [ServiceController::class, 'serviceInfo'])->name('info.service');
    Route::put('/services/{service}', [ServiceController::class, 'update']);
    Route::patch('services/{service}', [ServiceController::class, 'modifyStatus'])->name('modify.status.service');
});



Route::middleware('auth', 'collaborator', 'active')->group(function () {
    Route::get('/collaborator/services/{collaborator}', [UserController::class, 'getAssignedServices'])->name('my.assigned.services');
});
