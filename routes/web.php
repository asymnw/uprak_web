<?php

use Illuminate\Support\Facades\Route;
use App/Http/Controller/CategoriesController;
use App/Http/Controller/ProductsController;
use App/Http/Controller/elektroniksController;
use App/http/Controller/customersController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/category', [CategoriesController::class, 'index'])->name('category.index');
Route::get('/category', [CategoriesController::class, 'create'])->name('category.create');
Route::post('/category', [CategoriesController::class, 'store'])->name('category.store');
Route::get('/category/{id}', [CategoriesController::class, 'edit'])->name('category.edit');
Route::put('/category/{id}', [CategoriesController::class, 'update'])->name('category.update');
Route::delete('/category/{id}', [CategoriesController::class, 'destroy'])->name('category.destroy');
//
Route::get('products/', [ProductsController::class, 'index'])->name('.index');
Route::get('products/', [ProductsController::class, 'create'])->name('.create');
Route::post('products/', [ProductsController::class, 'store'])->name('.store');
Route::get('products/{id}', [ProductsController::class, 'edit'])->name('.edit');
Route::put('products/{id}', [ProductsController::class, 'update'])->name('.update');
Route::delete('products/{id}', [ProductsController::class, 'destroy'])->name('.destroy');
//
Route::get('/elektroniks', [ElektroniksController::class, 'index'])->name('category.index');
Route::get('/elektroniks', [ElektroniksController::class, 'create'])->name('category.create');
Route::post('/elektroniks', [ElektroniksController::class, 'store'])->name('category.store');
Route::get('/elektroniks/{id}', [ElektroniksController::class, 'edit'])->name('category.edit');
Route::put('/elektroniks/{id}', [ElektroniksController::class, 'update'])->name('category.update');
Route::delete('/elektroniks/{id}', [ElektroniksController::class, 'destroy'])->name('category.destroy');
//
Route::get('/category', [CustomersController::class, 'index'])->name('category.index');
Route::get('/category', [CustomersController::class, 'create'])->name('category.create');
Route::post('/category', [CustomersController::class, 'store'])->name('category.store');
Route::get('/category/{id}', [CustomersController::class, 'edit'])->name('category.edit');
Route::put('/category/{id}', [CustomersController::class, 'update'])->name('category.update');
Route::delete('/category/{id}', [CustomersController::class, 'destroy'])->name('category.destroy');
