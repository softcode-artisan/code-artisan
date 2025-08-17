<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AgronomistController;


Route::get('/', function () {
    return view('welcome');
});



Route::get('/login', [AuthController::class, 'index'])->name('index');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/404', [AuthController::class, 'notfound'])->name('notfound');
Route::post('/change-password', [AuthController::class, 'updatePassword'])->name('updatePassword');



Route::middleware(['auth','role:admin'])->group(function(){
    Route::get('admin/dashboard', [AdminController::class, 'index'])->name('index');
    Route::get('users', [AdminController::class, 'user'])->name('user');
    Route::post('users/store', [AdminController::class, 'store'])->name('store');
    Route::get('users/get/{id}', [AdminController::class, 'getUser'])->name('getUser');
    // For updating user
    Route::post('/users/update/{id}', [AdminController::class, 'updateUser']);
    Route::delete('/users/delete/{id}', [AdminController::class, 'destroy']);
});



Route::middleware(['auth' ,'role:agronomist'])->group(function(){

    Route::get('agronomist/dashboard', [AgronomistController::class, 'index'])->name('index');
    Route::get('categories', [CategoryController::class, 'category'])->name('category');
    Route::post('categories', [CategoryController::class, 'create'])->name('category.create');
    Route::get('categories/get/{id}', [CategoryController::class, 'getCategory'])->name('getCategory');
    Route::post('/categories/update/{id}', [CategoryController::class, 'updateCategory']);
    Route::delete('/categories/delete/{id}', [CategoryController::class, 'destroy']);



    Route::get('products', [ProductController::class, 'product'])->name('product');
    Route::post('products/store', [ProductController::class, 'store'])->name('store');
    Route::get('products/{id}/get', [ProductController::class, 'getProduct'])->name('getProduct');
    Route::post('/products/update/{id}', [ProductController::class, 'updateProduct']);
    Route::delete('/products/delete/{id}', [ProductController::class, 'destroy']);
    // same method
    Route::get('/get-products-by-category/{id}', [ProductController::class, 'getByCategory']);
    // Route::get('/get-products/{category}', [ProductController::class, 'getByCategory'])
    ;
    Route::get('/api/product-details/{product}', [ProductController::class, 'getProduct']);
    Route::get('/products/{id}/info', [ProductController::class, 'getProductInfo']);


    Route::get('/get-product-details/{product}', [ProductController::class, 'getProductInfo'])->name('getProductInfo');
    Route::get('products/top-sale', [ProductController::class, 'topSaleProduct'])->name('topSaleProduct');
    Route::get('products/expired', [ProductController::class, 'expiredProducts'])->name('expiredProducts');
    


    Route::get('sales', [SaleController::class, 'sale'])->name('sale');
    // Route::get('sales/create', [SaleController::class, 'create'])->name('create');
    // Route::post('sales/store', [SaleController::class, 'store'])->name('store');

    Route::get('/reports/sales', [ReportController::class, 'index'])->name('reports.sales');
    Route::get('/sales-by-hour', [ReportController::class, 'salesByHour']);

    

    Route::get('products/top', [ChartController::class, 'topProduct'])->name('topProduct');
    Route::get('products/top-selling', [ChartController::class, 'topSellingChart'])->name('topSellingChart');

});


Route::middleware(['auth', 'role:user'])->group(function () {
   Route::get('user/dashboard', [UserController::class, 'index'])->name('index');
   Route::get('user/my-sales', [SaleController::class, 'mySales'])->name('mySales');

});


Route::middleware(['auth'])->group(function () {
    Route::get('/yearly-sales-data', [DashboardController::class, 'getYearlySalesData']);
    Route::get('/daily-sales', [DashboardController::class, 'dailySalesData']);
    Route::get('/weekly-sales', [DashboardController::class, 'weeklySalesData']);


    Route::get('/get-products/{category}', [ProductController::class, 'getByCategory']);

    Route::get('/profile', [ProfileController::class, 'index'])->name('index');
    Route::post('/update-profile/{id}', [ProfileController::class, 'updateProfile'])->name('updateProfile');

    Route::get('sales/create', [SaleController::class, 'create'])->name('create');
    Route::post('sales/store', [SaleController::class, 'store'])->name('store');


    Route::get('/reports/out-of-stock-products', [ReportController::class, 'outOfStockProducts'])->name('reports.out_of_stock_products');
    Route::get('/reports/products', [ReportController::class, 'product'])->name('reports.products');

    Route::get('/reports/sales/pdf', [ReportController::class, 'exportPdf'])->name('reports.sales.pdf');
    Route::get('/reports/sales/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.sales.pdf');
    Route::get('/reports/sales/export-excel', [ReportController::class, 'exportExcel'])->name('reports.sales.excel');
});





