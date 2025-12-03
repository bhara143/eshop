
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FrontendController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\UserController;
use App\Http\Controllers\Front\WishlistController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RazorpayController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboards', function () {
//     return view('index');
//  });



 Route::post('delete-cart-item',[CartController::class,'deleteproduct']);
Route::post('update-cart',[CartController::class,'updateproduct']);


Route::post('add-to-wishlist',[WishlistController::class,'addwish']);

Route::post('delete-wishlist-item',[WishlistController::class,'deletewish']);

Route::get('load-cart-data',[CartController::class,'cartcount']);

Route::get('load-wish-count',[CartController::class,'wishlistcount']);


Route::middleware(['auth'])->group(function(){

Route::get('/razorpay',[RazorpayController::class,'index'])->name('razorpayment');
Route::post('/razorpay/payment',[RazorpayController::class,'payment'])->name('razorpay.payment');
    
    
    Route::post('add-to-cart',[CartController::class,'addtoproduct']);
    Route::get('cart',[CartController::class,'viewcart']);
    Route::get('checkout',[CheckoutController::class,'index']);

    Route::post('placeorder',[CheckoutController::class,'placeorder']);



    Route::get('my-orders',[UserController::class,'index']);

    Route::get('view-order/{id}',[UserController::class,'view']);

    Route::get('wishlist',[WishlistController::class,'index']);

    // Route::post('update/{id}',[CategoryController::class, 'update']);




});



// Auth::routes();
Route::get('view-category/{slug}',[FrontController::class,'category_view']);
Route::get('category/{cate_slug}/{pro_slug}',[FrontController::class,'productview']);

Route::get('/', [FrontController::class, 'index']);
Route::get('/category',[FrontController::class,'category']);

Route::middleware(['auth','isAdmin'])->group(function () {
Route::get('/dashboard',[FrontendController::class, 'index']);

Route::get('/categories',[CategoryController::class, 'index']);
Route::get('/add',[CategoryController::class, 'create']);
Route::post('/stores',[CategoryController::class, 'store']);
Route::get('edit/{id}',[CategoryController::class, 'edit']);
Route::post('update/{id}',[CategoryController::class, 'update']);
Route::get('delete/{id}',[CategoryController::class, 'delete']);

Route::get('products',[ProductController::class,'index']);
Route::get('/add_product',[ProductController::class,'create']);
Route::post('/product-insert',[ProductController::class,'insert']);
Route::get('edit-product/{id}',[ProductController::class,'edit']);
Route::post('update-insert/{id}',[ProductController::class,'update_product']);
Route::get('delete-product/{id}',[ProductController::class,'delete']);

Route::get('orders',[OrderController::class,'index']);
Route::get('admin/view-order/{id}',[OrderController::class,'view']);
Route::post('update-order/{id}',[OrderController::class,'updateorder']);

Route::get('order-history',[OrderController::class,'orderhistory']);

Route::get('users',[DashboardController::class,'index']);
Route::get('users-view/{id}',[DashboardController::class,'view']);
 });
Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
