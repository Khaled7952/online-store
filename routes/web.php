<?php

use Livewire\Livewire;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Website\BrandController;
use App\Http\Controllers\Website\CartController;
use App\Http\Controllers\Website\CategoryController;
use App\Http\Controllers\Website\CheckoutController;
use App\Http\Controllers\Website\ContactController;
use App\Http\Controllers\Website\DynamicPageController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\ProductController;
use App\Http\Controllers\Website\ProfileController;
use App\Http\Controllers\Website\WishlistController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;



Route::group(
    [

        'prefix' => LaravelLocalization::setLocale(),
        'as' => 'website.',
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
    ],
    function () {
        ################################## Auth ####################################
        Route::controller(RegisterController::class)->group(function () {
            Route::get('register', 'showRegistrationForm')->name('register.get');
            Route::post('register', 'register')->name('register.post');

            Route::get('verify-mobile', 'showVerifyMobileForm')->name('verify.mobile');
            Route::post('verify-mobile', 'verifyMobile')->name('verify.mobile.post');
            Route::post('verify-mobile/resend', 'resendOtp')->name('verify.mobile.resend');
        });

        Route::controller(LoginController::class)->group(function () {
            Route::get('login', 'showLoginForm')->name('login.get');
            Route::post('login', 'login')->name('login.post');
            Route::post('logout', 'logout')->name('logout.post');
        });

        Route::controller(ResetPasswordController::class)->group(function () {
            Route::get('password/forgot', 'showMobileForm')->name('password.forgot');
            Route::post('password/forgot', 'sendOtp')->name('password.sendOtp');

            Route::get('password/verify-otp', 'showOtpForm')->name('password.verify.form');
            Route::post('password/verify-otp', 'verifyOtp')->name('password.verifyOtp');

            Route::get('password/reset', 'showResetForm')->name('password.reset.form');
            Route::post('password/reset', 'resetPassword')->name('password.reset');
        });

        // Route::get('page/{slug}',  [DynamicPageController::class, 'showDynamicPage'])->name('dynamic.page');
        // Route::get('faqs',         [FaqController::class, 'showFaqPage'])->name('faqs.index');

        ################################# Brands Routes ######################################
        Route::prefix('brands')
            ->name('brands.')
            ->controller(BrandController::class)
            ->group(function () {
                Route::get('/', 'getBrands')->name('index');
                Route::get('/{slug}/products', 'getProductsByBrand')->name('products');
            });
        ################################# Categories Routes ######################################
        Route::prefix('categories')
            ->name('categories.')
            ->controller(CategoryController::class)
            ->group(function () {
                Route::get('/', 'getCategories')->name('index');
                Route::get('/{slug}/products', 'getProductsByCategory')->name('products');
            });

        ################################# Products Routes ######################################
        Route::prefix('products')
            ->name('products.')
            ->controller(ProductController::class)
            ->group(function () {
                Route::get('/show/{slug}', 'showProductPage')->name('show');
                Route::get('/{slug}/related-products', 'relatedProducts')->name('related');
                Route::get('/search/ajax', 'searchProducts')->name('search.ajax');
                Route::get('/{type}', 'getProductsByType')->name('by.type');
            });

        Route::get('shop', [HomeController::class, 'showShopPage'])->name('shop');

        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('page/{slug}', [DynamicPageController::class, 'showDynamicPage'])->name('dynamic.page');

         ################################ contacts Routes ##############################
            Route::get('contacts', [ContactController::class, 'index'])->name('contacts.get');
            Route::view('/branches', 'website.branches')->name('website.branches');
        ################################## Profile ####################################
        Route::group(['middleware' => 'auth:web'], function () {
            Route::controller(ProfileController::class)->group(function () {
                Route::get('user-profile', 'showProfile')->name('profile');
            });
            ################################ Wishlist Routes ##########################
            Route::get('wishlist', WishlistController::class)->name('wishlist');

            ################################ Cart Routes ##############################
            Route::get('cart', [CartController::class, 'showCartPage'])->name('cart');

            ################################ Payment Routes ##############################
            Route::get('checkout', [CheckoutController::class, 'showCheckoutPage'])->name('checkout.get');
            Route::post('checkout', [CheckoutController::class, 'checkout'])->name('checkout.post');
            Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

            Route::get('/checkout/error', [CheckoutController::class, 'error'])->name('checkout.error');


        });

        ################################ Cart Routes ##############################
Route::get('cart', [CartController::class, 'showCartPage'])->name('cart');

        //refactor mcammara conflict with livewier
        Livewire::setUpdateRoute(function ($handle) {
            return Route::post('/livewire/update', $handle)->name('livewire.update');
        });
    },
);
// Route::get('checkout/callback', [CheckoutController::class, 'callback']);
// Route::get('checkout/error', [CheckoutController::class, 'error']);

// Auth::routes();
