<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\ClientController;
use App\Http\Controllers\Dashboard\DepartmentController;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\SiteController;
use Illuminate\Support\Facades\Route;



Route::get('/', [HomeController::class, 'home'])->name('/');
Route::get('/viewsite', [SiteController::class, 'viewsite'])->name('viewsite');
Route::post('/updateSite', [SiteController::class, 'updateSite'])->name('updateSite');

Route::get('/viewDepart', [DepartmentController::class, 'viewDepart'])->name('viewDepart');
Route::get('/addDepart', [DepartmentController::class, 'addDepart'])->name('addDepart');
Route::post('/storeDepart', [DepartmentController::class, 'storeDepart'])->name('storeDepart');
Route::get('/deleteDepart/{id}', [DepartmentController::class, 'deleteDepart'])->name('deleteDepart');
Route::get('/editDepart/{id}', [DepartmentController::class, 'editDepart'])->name('editDepart');
Route::post('/updateDepart/{id}', [DepartmentController::class, 'updateDepart'])->name('updateDepart');
Route::post('/searchDepart', [DepartmentController::class, 'searchDepart'])->name('searchDepart');


Route::get('/viewProduct', [ProductController::class, 'viewProduct'])->name('viewProduct');
Route::get('/addProduct', [ProductController::class, 'addProduct'])->name('addProduct');
Route::post('/storeProduct', [ProductController::class, 'storeProduct'])->name('storeProduct');
Route::get('/deleteProduct/{id}', [ProductController::class, 'deleteProduct'])->name('deleteProduct');
Route::get('/editProduct/{id}', [ProductController::class, 'editProduct'])->name('editProduct');
Route::post('/updateProduct/{id}', [ProductController::class, 'updateProduct'])->name('updateProduct');
Route::post('/searchProduct', [ProductController::class, 'searchProduct'])->name('searchProduct');


Route::get('/viewClient', [ClientController::class, 'viewClient'])->name('viewClient');
Route::get('/deleteClient/{id}', [ClientController::class, 'deleteClient'])->name('deleteClient');
Route::post('/searchClient', [ClientController::class, 'searchClient'])->name('searchClient');

Route::get('/viewOrder', [OrderController::class, 'viewOrder'])->name('viewOrder');
Route::get('/viewOrderDone', [OrderController::class, 'viewOrderDone'])->name('viewOrderDone');
Route::get('/deleteOrder/{id}', [OrderController::class, 'deleteOrder'])->name('deleteOrder');
Route::post('/doneOrder/{id}', [OrderController::class, 'doneOrder'])->name('doneOrder');


Route::get('/pro', [AuthController::class, 'profile'])->name('pro');
Route::post('/saveProfile', [AuthController::class, 'saveProfile'])->name('saveProfile');
