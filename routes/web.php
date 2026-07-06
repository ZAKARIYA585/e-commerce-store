<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeatureFlagController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/products', [StorefrontController::class, 'products'])->middleware('feature:search')->name('products.index');
Route::get('/products/{product:slug}', [StorefrontController::class, 'product'])->name('products.show');

Route::middleware('feature:contact_form')->group(function (): void {
    Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
});
Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('feature:newsletter')->name('newsletter.store');
Route::delete('/newsletter', [NewsletterController::class, 'destroy'])->middleware('feature:newsletter')->name('newsletter.destroy');

Route::middleware('feature:cart')->group(function (): void {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/coupon', fn () => redirect()->route('cart.index'))->middleware('feature:coupons');
    Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->middleware('feature:coupons')->name('cart.coupon');
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->middleware('feature:profile_update')->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->middleware('feature:profile_update')->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/wishlist', [WishlistController::class, 'index'])->middleware('feature:wishlist')->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->middleware('feature:wishlist')->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->middleware('feature:wishlist')->name('wishlist.destroy');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->middleware('feature:invoice_pdf')->name('orders.invoice');
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->middleware(['feature:reviews', 'feature:ratings'])->name('reviews.store');
});

Route::middleware('feature:checkout')->group(function (): void {
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

Route::middleware(['auth', 'role:super_admin,admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('brands', BrandController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
    Route::patch('products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore');
    Route::resource('coupons', CouponController::class)->except('show')->middleware('feature:coupons');
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::get('reports', [ReportController::class, 'index'])->middleware('feature:reports')->name('reports.index');
    Route::get('reports/export/{type}', [ReportController::class, 'export'])->middleware('feature:reports')->name('reports.export');
    Route::get('homepage-hero', [SettingController::class, 'hero'])->name('hero.edit');
    Route::patch('homepage-hero', [SettingController::class, 'updateHero'])->name('hero.update');
    Route::get('advertisement-bar', [SettingController::class, 'advertisement'])->name('advertisement.edit');
    Route::patch('advertisement-bar', [SettingController::class, 'updateAdvertisement'])->name('advertisement.update');
    Route::get('features', [FeatureFlagController::class, 'index'])->name('features.index');
    Route::patch('features', [FeatureFlagController::class, 'update'])->name('features.update');
    Route::get('footer', [SettingController::class, 'footer'])->name('footer.edit');
    Route::patch('footer', [SettingController::class, 'updateFooter'])->name('footer.update');
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::patch('settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::resource('users', UserController::class)->except('show');
});

Route::get('/dashboard', fn () => redirect()->route(auth()->user()?->isAdmin() ? 'admin.dashboard' : 'home'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/auth.php';
