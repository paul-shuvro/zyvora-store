<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminStoreController;
use App\Http\Controllers\AnnouncementMessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerExperienceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EditorialShowcaseController;
use App\Http\Controllers\HeroSectionController;
use App\Http\Controllers\HomepageSectionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HeroSectionController::class, 'home'])->name('home');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::post('/newsletter', [PageController::class, 'newsletter'])->middleware('throttle:5,1')->name('newsletter.store');
Route::get('/{slug}', [PageController::class, 'show'])
    ->whereIn('slug', PageController::pageRoutes())
    ->name('pages.show');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/products/electronics-{productSlug}', fn (string $productSlug) => redirect()->route('products.show', 'electronic-'.$productSlug));
Route::get('/products/sports-{productSlug}', fn (string $productSlug) => redirect()->route('products.show', 'sport-'.$productSlug));
Route::get('/products/kits-{productSlug}', fn (string $productSlug) => redirect()->route('products.show', 'kit-'.$productSlug));
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::redirect('/categories/electronics', '/categories/electronic');
Route::redirect('/categories/sports', '/categories/sport');
Route::redirect('/categories/kits', '/categories/kit');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::post('/payments/sslcommerz/success', [PaymentController::class, 'success'])->name('payments.sslcommerz.success');
Route::post('/payments/sslcommerz/fail', [PaymentController::class, 'fail'])->name('payments.sslcommerz.fail');
Route::post('/payments/sslcommerz/cancel', [PaymentController::class, 'cancel'])->name('payments.sslcommerz.cancel');
Route::post('/payments/sslcommerz/ipn', [PaymentController::class, 'ipn'])->name('payments.sslcommerz.ipn');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware(['auth', 'customer'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profile/picture', [ProfileController::class, 'updatePicture'])->name('profile.picture.update');
    Route::put('/profile/avatar', [ProfileController::class, 'selectAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/picture', [ProfileController::class, 'removePicture'])->name('profile.picture.destroy');
    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::get('/notifications', [CustomerExperienceController::class, 'notifications'])->name('notifications.index');
    Route::patch('/notifications/read-all', [CustomerExperienceController::class, 'readAllNotifications'])->name('notifications.read-all');
    Route::get('/notifications/{notification}', [CustomerExperienceController::class, 'readNotification'])->name('notifications.read');
    Route::get('/account-activity', [CustomerExperienceController::class, 'activity'])->name('account-activity.index');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::post('/wishlist/{product}/move-to-cart', [WishlistController::class, 'moveToCart'])->name('wishlist.move-to-cart');
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}/confirmation', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancellation-request', [CustomerExperienceController::class, 'requestCancellation'])->name('orders.cancellation-request');
    Route::post('/products/{product}/reviews', [CustomerExperienceController::class, 'storeReview'])->name('products.reviews.store');
    Route::get('/payments/{order}', [PaymentController::class, 'result'])->name('payments.result');
    Route::post('/payments/{order}/retry', [PaymentController::class, 'retry'])->name('payments.retry');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.store');

Route::middleware('admin')->prefix('admin')->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/hero', [HeroSectionController::class, 'edit'])->name('admin.hero.edit');
    Route::post('/hero', [HeroSectionController::class, 'update'])->name('admin.hero.update');

    Route::get('/categories', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::post('/categories', [CategoryController::class, 'update'])->name('admin.categories.update');

    Route::get('/products', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'editProduct'])->name('admin.products.item.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    Route::get('/homepage-sections', [HomepageSectionController::class, 'edit'])->name('admin.homepage-sections.edit');
    Route::post('/homepage-sections', [HomepageSectionController::class, 'update'])->name('admin.homepage-sections.update');
    Route::get('/editorial-showcases', [EditorialShowcaseController::class, 'edit'])->name('admin.editorial-showcases.edit');
    Route::post('/editorial-showcases', [EditorialShowcaseController::class, 'update'])->name('admin.editorial-showcases.update');
    Route::get('/announcements', [AnnouncementMessageController::class, 'edit'])->name('admin.announcements.edit');
    Route::post('/announcements', [AnnouncementMessageController::class, 'update'])->name('admin.announcements.update');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::get('/orders/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('admin.orders.invoice');
    Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('admin.orders.update');
    Route::patch('/orders/{order}/cancellation-request', [AdminOrderController::class, 'resolveCancellation'])->name('admin.orders.cancellation.resolve');

    Route::get('/reports', [AdminStoreController::class, 'reports'])->name('admin.reports.index');
    Route::get('/customers', [AdminStoreController::class, 'customers'])->name('admin.customers.index');
    Route::get('/reviews', [AdminStoreController::class, 'reviews'])->name('admin.reviews.index');
    Route::patch('/reviews/{review}', [AdminStoreController::class, 'updateReview'])->name('admin.reviews.update');
    Route::get('/coupons', [AdminStoreController::class, 'coupons'])->name('admin.coupons.index');
    Route::post('/coupons', [AdminStoreController::class, 'storeCoupon'])->name('admin.coupons.store');
    Route::patch('/coupons/{coupon}', [AdminStoreController::class, 'updateCoupon'])->name('admin.coupons.update');
});
