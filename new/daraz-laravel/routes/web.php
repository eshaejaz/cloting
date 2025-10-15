<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/
Route::view('/', 'welcome')->name('home');

/* Categories (names match your Blade) */
Route::view('/summer',        'categories.summer')->name('summer');
Route::view('/daily-wear',    'categories.dailywear')->name('dailywear');
Route::view('/glam-pret',     'categories.glam')->name('glam-pret');
Route::view('/signature',     'categories.signature')->name('signature');
Route::view('/formals',       'categories.formals')->name('formals');
Route::view('/co-ords',       'categories.co-ords')->name('co-ords');
Route::view('/eastern-tops',  'categories.eastern-tops')->name('eastern-tops');

/* Accessories (route names match your Blade exactly) */
Route::view('/watches',        'accessories.watches')->name('watches');
Route::view('/belts',          'accessories.belts')->name('belts');
Route::view('/sunglasses',     'accessories.sunglasses')->name('glassess'); // Blade uses 'glassess'
Route::view('/jewelry',        'accessories.jewelry')->name('jewerly');     // Blade uses 'jewerly'
Route::view('/hair-accessories','accessories.hair')->name('hair-accessories');

// Optional alias for old Blade that calls route('Hair Accessories')
Route::get('/hair', fn () => redirect()->route('hair-accessories'))->name('Hair Accessories');

/*
|--------------------------------------------------------------------------
| Cart (guests can add/view)
|--------------------------------------------------------------------------
*/
Route::get('/cart',      [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/buy-now',  [CartController::class, 'buyNow'])->name('cart.buyNow');

// Optional alias so legacy code route('cart.get') still works
Route::get('/cart-page', [CartController::class, 'index'])->name('cart.get');

/*
|--------------------------------------------------------------------------
| Checkout (placeholder so links don't break)
|--------------------------------------------------------------------------
*/
Route::get('/checkout', fn () =>
    redirect()->route('cart.index')->with('success', 'Proceed to checkout (placeholder).')
)->name('checkout.show');

Route::post('/checkout', fn () =>
    back()->with('success', 'Order placed (placeholder).')
)->name('checkout.place');

/*
|--------------------------------------------------------------------------
| Auth-only pages (if you use Breeze/Jetstream)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/', fn () => view('welcome'))->name('home');

// ---- CART ----
Route::get('/cart',        [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add',   [CartController::class, 'add'])->name('cart.add');
Route::post('/buy-now',    [CartController::class, 'buyNow'])->name('cart.buyNow');

// (IMPORTANT) Remove any old routes like:
// Route::match(['GET','POST'], '/cart/add/{product?}', function () { ... });
// Route::post('/cart/add/{product}', ...);
// Route::post('/buy-now/{product}', ...);
// and any “checkout disabled” temp routes that show the alert.

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/buy-now', [CartController::class, 'buyNow'])->name('cart.buyNow');

require __DIR__.'/auth.php';
