<?php

use App\Http\Controllers\Admin\AdminBoardController;
use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Client\AccountController;
use App\Http\Controllers\Client\BoardController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\PostController;
use App\Http\Controllers\Seller\SellerBoardController;
use App\Http\Controllers\Seller\SellerDashboardController;
use App\Http\Controllers\Seller\SellerOrderController;
use Illuminate\Support\Facades\Route;

// Public Client Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/categories', [BoardController::class, 'categories'])->name('categories.index');
Route::get('/boards', [BoardController::class, 'index'])->name('boards.index');
Route::get('/boards/{slug}', [BoardController::class, 'show'])->name('boards.show');
Route::get('/map', [BoardController::class, 'map'])->name('map.index');

Route::get('/news', [PostController::class, 'index'])->name('posts.index');
Route::get('/news/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Cart Routes (Guest Session + Logged-in DB)
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::delete('/items/{item}', [CartController::class, 'remove'])->name('remove');
    Route::post('/coupon', [CartController::class, 'applyCoupon'])->name('coupon.apply');
    Route::delete('/coupon', [CartController::class, 'removeCoupon'])->name('coupon.remove');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Payment Gateway Callbacks
Route::get('/payment/vnpay/callback', [CheckoutController::class, 'vnpayCallback'])->name('payment.vnpay.callback');
Route::match(['get', 'post'], '/payment/momo/callback', [CheckoutController::class, 'momoCallback'])->name('payment.momo.callback');

// Authenticated Customer Routes
Route::middleware(['auth', 'role:customer,seller,admin'])->group(function () {
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/', [CheckoutController::class, 'store'])->name('store');
        Route::get('/gateway/{order}', [CheckoutController::class, 'gateway'])->name('gateway');
        Route::get('/success/{orderCode}', [CheckoutController::class, 'success'])->name('success');
        Route::post('/orders/{order}/proof', [CheckoutController::class, 'uploadProof'])->name('proof');
        Route::post('/orders/{order}/sandbox-pay', [CheckoutController::class, 'simulateGatewayPaid'])->name('sandbox-pay');
    });

    Route::prefix('account')->name('account.')->group(function () {
        Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
        Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');
        Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
        Route::get('/orders/{order}', [AccountController::class, 'showOrder'])->name('orders.show');
        Route::post('/orders/{order}/cancel', [AccountController::class, 'cancelOrder'])->name('orders.cancel');
        Route::get('/payments', [AccountController::class, 'payments'])->name('payments');
        Route::get('/wishlist', [AccountController::class, 'wishlist'])->name('wishlist');
        Route::post('/wishlist/{board}', [AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');
        Route::post('/boards/{board}/reviews', [AccountController::class, 'storeReview'])->name('reviews.store');
        Route::get('/notifications', [AccountController::class, 'notifications'])->name('notifications');
    });
});

// Partner Onboarding (Any logged-in user can register as seller)
Route::middleware('auth')->group(function () {
    Route::get('/seller/register', [SellerDashboardController::class, 'profile'])->name('seller.register');
    Route::post('/seller/register', [SellerDashboardController::class, 'updateProfile'])->name('seller.register.store');
});

// Seller / Partner Area
Route::prefix('seller')->name('seller.')->middleware(['auth', 'role:seller,admin'])->group(function () {
    Route::get('/', [SellerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [SellerDashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [SellerDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/revenue', [SellerDashboardController::class, 'revenue'])->name('revenue');
    Route::get('/reviews', [SellerDashboardController::class, 'reviews'])->name('reviews');
    Route::post('/reviews/{review}/reply', [SellerDashboardController::class, 'replyReview'])->name('reviews.reply');

    Route::resource('boards', SellerBoardController::class)->except(['show']);
    Route::delete('board-images/{image}', [SellerBoardController::class, 'deleteImage'])->name('boards.images.delete');
    Route::post('boards/{board}/availability-block', [SellerBoardController::class, 'addAvailabilityBlock'])->name('boards.availability-block');

    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{item}/confirm', [SellerOrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/orders/{item}/reject', [SellerOrderController::class, 'reject'])->name('orders.reject');
});

// Admin Area
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports.index');

    Route::resource('boards', AdminBoardController::class)->except(['show']);
    Route::post('/boards/{board}/approve', [AdminBoardController::class, 'approve'])->name('boards.approve');
    Route::post('/boards/{board}/reject', [AdminBoardController::class, 'reject'])->name('boards.reject');
    Route::get('/map-locations', [AdminBoardController::class, 'mapManager'])->name('boards.map');
    Route::post('/boards/{board}/coordinates', [AdminBoardController::class, 'updateCoordinates'])->name('boards.coordinates');
    Route::get('/availabilities', [AdminBoardController::class, 'availabilities'])->name('availabilities.index');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/mark-paid', [AdminOrderController::class, 'markPaid'])->name('orders.mark-paid');
    Route::get('/payments', [AdminOrderController::class, 'payments'])->name('payments.index');

    Route::get('/customers', [AdminUserController::class, 'customers'])->name('users.customers');
    Route::get('/sellers', [AdminUserController::class, 'sellers'])->name('users.sellers');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('/sellers/{profile}/verify', [AdminUserController::class, 'verifySeller'])->name('sellers.verify');
    Route::get('/roles', [AdminUserController::class, 'roles'])->name('roles.index');
    Route::post('/roles/{role}/permissions', [AdminUserController::class, 'syncPermissions'])->name('roles.permissions');

    Route::get('/categories', [AdminContentController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminContentController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminContentController::class, 'deleteCategory'])->name('categories.destroy');

    Route::get('/coupons', [AdminContentController::class, 'coupons'])->name('coupons.index');
    Route::post('/coupons', [AdminContentController::class, 'storeCoupon'])->name('coupons.store');
    Route::post('/coupons/{coupon}/toggle', [AdminContentController::class, 'toggleCoupon'])->name('coupons.toggle');

    Route::get('/reviews', [AdminContentController::class, 'reviews'])->name('reviews.index');
    Route::post('/reviews/{review}/toggle', [AdminContentController::class, 'toggleReview'])->name('reviews.toggle');

    Route::get('/posts', [AdminContentController::class, 'posts'])->name('posts.index');
    Route::post('/posts', [AdminContentController::class, 'storePost'])->name('posts.store');
    Route::delete('/posts/{post}', [AdminContentController::class, 'deletePost'])->name('posts.destroy');

    Route::get('/banners', [AdminContentController::class, 'banners'])->name('banners.index');
    Route::post('/banners', [AdminContentController::class, 'storeBanner'])->name('banners.store');
    Route::delete('/banners/{banner}', [AdminContentController::class, 'deleteBanner'])->name('banners.destroy');

    Route::get('/contacts', [AdminContentController::class, 'contacts'])->name('contacts.index');
    Route::post('/contacts/{contact}/reply', [AdminContentController::class, 'replyContact'])->name('contacts.reply');

    Route::get('/settings', [AdminContentController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [AdminContentController::class, 'updateSettings'])->name('settings.update');
});
