<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactStore'])->name('contact.store');
Route::post('/newsletter', [HomeController::class, 'newsletter'])->name('newsletter');
Route::get('/search', [HomeController::class, 'search'])->name('search');

// Product Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('products.category');

// Auth Routes (Customer)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Customer Protected Routes
Route::middleware('auth')->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/{order}/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/{order}/payment-confirm', [CheckoutController::class, 'paymentConfirm'])->name('checkout.payment.confirm');

    // Customer Dashboard
    Route::get('/customer/dashboard', [UserController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/customer/profile', [UserController::class, 'profile'])->name('customer.profile');
    Route::post('/customer/profile', [UserController::class, 'updateProfile'])->name('customer.profile.update');
    Route::post('/customer/password', [UserController::class, 'updatePassword'])->name('customer.password.update');
    Route::get('/customer/orders', [UserController::class, 'orders'])->name('customer.orders');
    Route::get('/customer/orders/{id}', [UserController::class, 'orderShow'])->name('customer.orders.show');
    Route::post('/customer/orders/{id}/cancel', [UserController::class, 'orderCancel'])->name('customer.orders.cancel');
    Route::get('/customer/wishlist', [UserController::class, 'wishlist'])->name('customer.wishlist');
    Route::get('/customer/reviews', [UserController::class, 'reviews'])->name('customer.reviews');

    // Wishlist AJAX
    Route::post('/wishlist/add/{productId}', [ProductController::class, 'addToWishlist'])->name('wishlist.add');
    Route::post('/wishlist/remove/{productId}', [ProductController::class, 'removeFromWishlist'])->name('wishlist.remove');

    // Review
    Route::post('/products/{productId}/review', [ProductController::class, 'review'])->name('products.review');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Products
        Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('admin.products.store');
        Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('admin.products.update');
        Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');
        Route::post('/products/{id}/upload-images', [AdminProductController::class, 'uploadImages'])->name('admin.products.upload-images');
        Route::delete('/products/images/{id}', [AdminProductController::class, 'deleteImage'])->name('admin.products.delete-image');

        // Categories
        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
        Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('admin.categories.create');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
        Route::get('/categories/{id}/edit', [AdminCategoryController::class, 'edit'])->name('admin.categories.edit');
        Route::put('/categories/{id}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');

        // Orders
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
        Route::put('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');
        Route::delete('/orders/{id}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');

        // Customers
        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('admin.customers.index');
        Route::get('/customers/{id}', [AdminCustomerController::class, 'show'])->name('admin.customers.show');
        Route::put('/customers/{id}/status', [AdminCustomerController::class, 'updateStatus'])->name('admin.customers.status');
        Route::delete('/customers/{id}', [AdminCustomerController::class, 'destroy'])->name('admin.customers.destroy');

        // Payments
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('admin.payments.index');
        Route::get('/payments/{id}', [AdminPaymentController::class, 'show'])->name('admin.payments.show');
        Route::put('/payments/{id}/verify', [AdminPaymentController::class, 'verify'])->name('admin.payments.verify');

        // Reports
        Route::get('/reports/sales', [AdminReportController::class, 'sales'])->name('admin.reports.sales');
        Route::get('/reports/export', [AdminReportController::class, 'export'])->name('admin.reports.export');

        // Messages
        Route::get('/messages', [MessageController::class, 'index'])->name('admin.messages.index');
        Route::get('/messages/{id}', [MessageController::class, 'show'])->name('admin.messages.show');
        Route::delete('/messages/{id}', [MessageController::class, 'destroy'])->name('admin.messages.destroy');

        // Banners
        Route::get('/banners', [AdminBannerController::class, 'index'])->name('admin.banners.index');
        Route::get('/banners/create', [AdminBannerController::class, 'create'])->name('admin.banners.create');
        Route::post('/banners', [AdminBannerController::class, 'store'])->name('admin.banners.store');
        Route::get('/banners/{id}/edit', [AdminBannerController::class, 'edit'])->name('admin.banners.edit');
        Route::put('/banners/{id}', [AdminBannerController::class, 'update'])->name('admin.banners.update');
        Route::delete('/banners/{id}', [AdminBannerController::class, 'destroy'])->name('admin.banners.destroy');
    });
});

