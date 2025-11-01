<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;



Route::get('/', function () {
    return view('home');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route ::get('/products',[ProductController::class,'index'])
->middleware(['auth','verified'])
->name('products');

Route::post('/login',[AuthenticatedSessionController::class,'store'])
->middleware('redirect.after.login');

Route::get('/dashboard', function () {
    $products = Product::all();
    return view('dashboard', compact('products'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/cart',[CartController::class,'index'])->name('cart.index');
Route::post('/cart/add{id}',[CartController::class,'add'])->name('cart.add');
Route::post('/cart/update{id}',[CartController::class,'update'])->name('cart.update');
Route::post('/cart/remove{id}',[CartController::class,'remove'])->name('cart.remove');
Route::post('/cart/clear',[CartController::class,'clear'])->name('cart.clear');

Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('place.order');

Route::post('/process-payment', [PaymentController::class, 'process'])->name('process.payment');
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failure', [PaymentController::class, 'failure'])->name('payment.failure');


Route::middleware(['auth'])->group(function () {
    Route::get('/account', [UserController::class, 'index'])->name('user.account');
    Route::get('/account/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/account/update', [UserController::class, 'update'])->name('user.update');
    Route::get('/account/orders', [UserController::class, 'orders'])->name('user.orders');
    Route::get('/account/address', [UserController::class, 'address'])->name('user.address');
    Route::post('/account/address/update', [UserController::class, 'updateAddress'])->name('user.address.update');
});

Route::get('/index', [ProductController::class, 'index'])->name('products.index'); 
Route::get('/category/{slug}', [ProductController::class,'byCategory'])->name('category.products'); 



Route::post('/mpesa/callback', [MpesaController::class, 'callback']);

Route::post('/checkout',[CheckoutController::class,'handleCheckout'])->name('checkout');



require __DIR__.'/auth.php';
