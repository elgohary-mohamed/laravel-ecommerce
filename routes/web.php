<?php

use App\Http\Controllers\wishlistcontroller;
use App\Http\Controllers\Product_controller;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/home', [Product_controller::class, 'home']);


/*
|--------------------------------------------------------------------------
| PRODUCT (ADMIN + FRONT)
|--------------------------------------------------------------------------
*/

// admin product
Route::get('admin/product', [Product_controller::class, 'index_product']);
Route::post('admin/product', [Product_controller::class, 'store_product']);

// show product
Route::get('/product/{id}', [Product_controller::class, 'show_product']);


/*
|--------------------------------------------------------------------------
| CATEGORY
|--------------------------------------------------------------------------
*/

Route::get('admin/category', [Product_controller::class, 'index_category']);
Route::post('admin/category', [Product_controller::class, 'store_category']);
Route::delete('admin/category/{id}', [Product_controller::class, 'destroy_category']);
Route::get('admin/editcategory/{id}', [Product_controller::class, 'edit_category']);
Route::put('admin/category/{id}', [Product_controller::class, 'update_category']);


/*
|--------------------------------------------------------------------------
| SUBCATEGORY
|--------------------------------------------------------------------------
*/

Route::get('admin/subcategory', [Product_controller::class, 'index_subcategory']);
Route::post('admin/subcategory', [Product_controller::class, 'store_subcategory']);
Route::delete('admin/subcategory/{id}', [Product_controller::class, 'destroy_subcategory']);
Route::get('/subcategories/{id}', [Product_controller::class, 'getSubcategories']);
// show subcategory products
Route::get('subcategory/{id}', [Product_controller::class, 'show_subcategory']);


/*
|--------------------------------------------------------------------------
| BRAND
|--------------------------------------------------------------------------
*/

Route::get('admin/brands', [Product_controller::class, 'index_brands']);
Route::post('admin/brands', [Product_controller::class, 'store_brands']);
Route::delete('admin/brands/{id}', [Product_controller::class, 'destroy_brands']);
Route::get('/brands/{id}', [Product_controller::class, 'getBrands']);





// checkout
Route::get('/order/checkout', [OrderController::class, 'checkout']);
Route::post('/order/checkout', [OrderController::class, 'store']);
Route::get('/order/index', [OrderController::class,'index']);
/*
|--------------------------------------------------------------------------
| AUTH (LARAVEL BREEZE)
|--------------------------------------------------------------------------
*/

Route::post('/cart/add/{id}', [CartController::class, 'add']);
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/remove/{id}', [CartController::class, 'remove']);
Route::post('/cart/decrease/{id}', [CartController::class, 'decrease']);
// Route::get('/dashboard', function () {return view('dashboard');})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/home', [Product_controller::class, 'home'])->name('home');






Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



/*
|--------------------------------------------------------------------------
| WISHLIST
|--------------------------------------------------------------------------
*/

Route::get('/wishlist', [wishlistcontroller::class, 'index']);
Route::post('/wishlist/toggle/{id}', [WishlistController::class, 'toggle']);
Route::delete('/wishlist/remove/{id}', [wishlistcontroller::class, 'remove']);


/*
|--------------------------------------------------------------------------
| CART
|--------------------------------------------------------------------------
*/

// Route::post('/cart/add/{id}', [CartController::class, 'add']);
// Route::get('/cart', [CartController::class, 'index']);
// Route::post('/cart/remove/{id}', [CartController::class, 'remove']);





    });

require __DIR__.'/auth.php';
