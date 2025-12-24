<?php

// use App\Http\Controllers\Admin\CategoryController;
// use App\Http\Controllers\Admin\PostController;
// use App\Http\Controllers\Admin\TagController;
// use App\Http\Controllers\AuthController;
// use App\Http\Controllers\HomeController;
// use Illuminate\Support\Facades\Route;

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
// single route with view
// Route::get('/',[HomeController::class , 'index'])->name('home');

// Route::get('/article/{id}',[HomeController::class , 'article'])->name('article');

// single route with controller
// Route::get('/students',[StudentController::class,'index']);

// Route::get('/admin/category',[CategoryController::class , 'index'])->name('admin.category.index');
// Route::get('/admin/category/create',[CategoryController::class , 'create'])->name('admin.category.create');
// Route::post('/admin/category/store',[CategoryController::class , 'store'])->name('admin.category.store');
// Route::get('/admin/category/{id}',[CategoryController::class , 'edit'])->name('admin.category.edit');
// Route::put('/admin/category/{id}',[CategoryController::class , 'update'])->name('admin.category.update');
// Route::delete('/admin/category/{id}',[CategoryController::class , 'delete'])->name('admin.category.delete');



// Route::get('/admin/tag' , [TagController::class , 'index'])->name('admin.tag.index');
// Route::get('/admin/tag/create',[TagController::class , 'create'])->name('admin.tag.create');
// Route::post('/admin/tag/store',[TagController::class , 'store'])->name('admin.tag.store');
// Route::get('/admin/tag/{id}',[TagController::class , 'edit'])->name('admin.tag.edit');
// Route::put('/admin/tag/{id}',[TagController::class , 'update'])->name('admin.tag.update');
// Route::delete('/admin/tag/{id}',[TagController::class , 'delete'])->name('admin.tag.delete');


// Route perfix Group
// Route::prefix('admin')->group(function () {
//     Route::get('/category', [CategoryController::class, 'index'])->name('admin.category.index');
//     Route::get('/category/create', [CategoryController::class, 'create'])->name('admin.category.create');
//     Route::post('/category/store', [CategoryController::class, 'store'])->name('admin.category.store');
//     Route::get('/category/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit');
//     Route::put('/category/{id}', [CategoryController::class, 'update'])->name('admin.category.update');
//     Route::delete('/category/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');



//     Route::get('/tag', [TagController::class, 'index'])->name('admin.tag.index');
//     Route::get('/tag/create', [TagController::class, 'create'])->name('admin.tag.create');
//     Route::post('/tag/store', [TagController::class, 'store'])->name('admin.tag.store');
//     Route::get('/tag/{id}', [TagController::class, 'edit'])->name('admin.tag.edit');
//     Route::put('/tag/{id}', [TagController::class, 'update'])->name('admin.tag.update');
//     Route::delete('/tag/{id}', [TagController::class, 'delete'])->name('admin.tag.delete');
// });

// Route::get('/login',[AuthController::class , 'login'])->name('login');
// Route::post('/authenticate',[AuthController::class , 'authenticate'])->name('authenticate');
// Route::post('/logout',[AuthController::class , 'logout'])->name('logout');



// Route Name Perfix Group
// Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
//     Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
//     Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
//     Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
//     Route::get('/category/{id}', [CategoryController::class, 'edit'])->name('category.edit');
//     Route::put('/category/{id}', [CategoryController::class, 'update'])->name('category.update');
//     Route::delete('/category/{id}', [CategoryController::class, 'delete'])->name('category.delete');


//     Route::get('/tag', [TagController::class, 'index'])->name('tag.index');
//     Route::get('/tag/create', [TagController::class, 'create'])->name('tag.create');
//     Route::post('/tag/store', [TagController::class, 'store'])->name('tag.store');
//     Route::get('/tag/{id}', [TagController::class, 'edit'])->name('tag.edit');
//     Route::put('/tag/{id}', [TagController::class, 'update'])->name('tag.update');
//     Route::delete('/tag/{id}', [TagController::class, 'delete'])->name('tag.delete');


//     Route::get('/post', [PostController::class, 'index'])->name('post.index');
//     Route::get('/post/create', [PostController::class, 'create'])->name('post.create');
//     Route::post('/post/store', [PostController::class, 'store'])->name('post.store');
//     Route::get('/post/{id}', [PostController::class, 'edit'])->name('post.edit');
//     Route::put('/post/{id}', [PostController::class, 'update'])->name('post.update');
//     Route::delete('/post/{id}', [PostController::class, 'delete'])->name('post.delete');
// });

use App\Http\Controllers\ProductController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController as ControllersProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class,'index'])->name('home');
Route::get('/product/{id}', [ProductController::class,'show'])->name('product.show');

Route::post('/checkout/{id}', [PaymentController::class,'checkout'])->name('checkout');
Route::post('/verify', [PaymentController::class,'verifyTransaction'])->name('verify.transaction');
