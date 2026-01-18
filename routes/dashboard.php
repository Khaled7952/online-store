<?php

use App\Http\Controllers\Dashboard\AttributeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\WelcomeController;
use App\Http\Controllers\Dashboard\Auth\AuthController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\Dashboard\Auth\ResetPasswordController;
use App\Http\Controllers\Dashboard\Auth\ForgetPasswordController;
use App\Http\Controllers\Dashboard\BrandController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\ContactController;
use App\Http\Controllers\Dashboard\CouponController;
use App\Http\Controllers\Dashboard\ManageAdminsController;
use App\Http\Controllers\Dashboard\ManagerAdminsController;
use App\Http\Controllers\Dashboard\ManagerUsersController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\PageController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\ReturnOrdersController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\SliderController;
use App\Http\Controllers\Dashboard\TagController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\WordlController;
use App\Http\Controllers\UploadImageSummernoteController;
use App\Http\Middleware\MarkNotificationAsRead;
use App\Models\Tag;
use Illuminate\Http\Request;
use Livewire\Livewire;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale() . '/dashboard',
        'as' => 'dashboard.',
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
    ],
    function () {
        ################# Auth ##############################
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.post');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        ################################# Reset Password #############################
        Route::group(['prefix' => 'password', 'as' => 'password.'], function () {
            Route::controller(ForgetPasswordController::class)->group(function () {
                Route::get('email', 'showEmailForm')->name('email');
                Route::post('email', 'sendOtp')->name('email.post');
                Route::get('verify/{email}', 'showOtpForm')->name('verify');
                Route::post('verify/', 'verifyOtp')->name('verify.post');
            });
            Route::controller(ResetPasswordController::class)->group(function () {
                Route::get('reset/{email}', 'showResetForm')->name('reset');
                Route::post('reset', 'resetPassword')->name('reset.post');
            });
        });
        ################################## End Pssword #################################

        ################# Protected Routed  ##############################
        Route::group(['middleware' => 'auth:admin'], function () {
            ####################################### Welcome Routes #######################################
            Route::get('welcome', [WelcomeController::class, 'index'])->name('welcome');

            ####################################### Welcome Routes #######################################
            Route::resource('admins', ManageAdminsController::class);
            Route::get('profile', [ManageAdminsController::class, 'profile'])->name('admins.profile');
            Route::patch('profile', [ManageAdminsController::class, 'updateProfile'])->name('admins.profile.update');

            ############################ Shipping & Countries ##########################
            Route::group(['middleware' => 'can:global_shipping'], function () {
                Route::controller(WordlController::class)->group(function () {
                    Route::prefix('countries')
                        ->name('countries.')
                        ->group(function () {
                            Route::get('/', 'getAllCountries')->name('index');
                            Route::get('/governorates', 'getAllGovernoratesInSystem')->name('getAllGovernorates');
                            Route::get('/{country_id}/governorates', 'getGovByCountryId')->name('governorates.index');
                            Route::get('/change-status/{country_id}', 'changeStatus')->name('status');
                        });

                    Route::prefix('governorates')
                        ->name('governorates.')
                        ->group(function () {
                            Route::get('/cities', 'getAllCitiesInSystem')->name('getAllCities');
                            Route::get('/{gov_id}/cities', 'getCitiesByGovId')->name('cities.index');
                            Route::get('/change-status/{gov_id}', 'changeGovStatus')->name('status');
                            Route::put('/shipping-price', 'changeShippingPrice')->name('shipping-price');
                        });
                    Route::prefix('cities')
                        ->name('cities.')
                        ->group(function () {
                            Route::get('/change-status/{city_id}', 'changeCityStatus')->name('status');
                            Route::put('/shipping-price', 'changeShippingPrice')->name('shipping-price');
                            Route::get('/search', 'searchCities')->name('search');
                        });
                });
            });
            ############################### End Shipping ###############################

            ############################### Category Routes ###############################
            Route::group(['middleware' => 'can:categories'], function () {
                Route::resource('categories', CategoryController::class)->except('show');
                Route::get('categories-all', [CategoryController::class, 'getAll'])->name('categories.all');
            });
            ############################### End categories ###############################

            ############################### Brands Routes ###############################
            Route::group(['middleware' => 'can:brands'], function () {
                Route::resource('brands', BrandController::class)->except('show');
                Route::get('brands-all', [BrandController::class, 'getAll'])->name('brands.all');
            });
            ############################### End Brands ###############################

            ############################### Coupons Routes ###############################
            Route::group(['middleware' => 'can:coupons'], function () {
                Route::resource('coupons', CouponController::class)->except('show');
                Route::get('coupons-all', [CouponController::class, 'getAll'])->name('coupons.all');
            });
            ############################### End Coupouns ###############################

            ############################### Attributes Routes #############################
            Route::group(['middleware' => 'can:attributes'], function () {
                Route::resource('attributes', AttributeController::class);
                Route::get('attributes-all', [AttributeController::class, 'getAll'])->name('attributes.all');
            });
            ############################### End attributes ################################

            ######################## Products Routes ########################

            Route::group(['middleware' => 'can:products'], function () {
                Route::resource('products', ProductController::class);

                Route::get('products-all', [ProductController::class, 'getAll'])->name('products.all');
                Route::post('products/status', [ProductController::class, 'changeStatus'])->name('products.status');

                //Variants
                Route::get('products/variants/{variant_id}', [ProductController::class, 'deleteVariant'])->name('products.variants.delete');

                Route::group(['middleware' => 'can:products.restore'], function () {
                    Route::get('products-deleted', [ProductController::class, 'indexDeleted'])->name('products.deleted.index');
                    Route::get('products-deleted/all', [ProductController::class, 'getAllDeleted'])->name('products.allDeleted');
                });

                Route::post('products/{id}/restore', [ProductController::class, 'restore'])
                    ->middleware('can:products.restore')
                    ->name('products.restore');

                Route::delete('products/{id}/force-delete', [ProductController::class, 'forceDelete'])
                    ->middleware('can:products.force_delete')
                    ->name('products.force_delete');
            });

            ######################## End products ########################

            ######################## Update Tags ########################

            Route::group(['middleware' => 'can:products'], function () {
                Route::get('alltags', [TagController::class, 'index'])->name('tags.index');

                Route::put('tags/update', [TagController::class, 'update'])->name('tags.update');
            });

            ############## Return Tags ####################################
            // routes/web.php
            Route::get('/tags', function (Request $request) {
                $search = $request->input('search', '');
                return Tag::query()
                    ->where('name->ar', 'LIKE', "%{$search}%")
                    ->orWhere('name->en', 'LIKE', "%{$search}%")
                    ->limit(10)
                    ->get()
                    ->map(function ($tag) {
                        return [
                            'id' => $tag->id,
                            'value' => app()->getLocale() === 'ar' ? $tag->getTranslation('name', 'ar') : $tag->getTranslation('name', 'en'),
                        ];
                    });
            });

            ############## Return Tags ####################################

            ######################## Users  ########################

            Route::group(['middleware' => 'can:users.view'], function () {
                Route::resource('users', UserController::class);
                Route::post('users/status', [UserController::class, 'changeStatus'])
                    ->middleware('can:users.changeStatus')
                    ->name('users.status');
                Route::get('users-all', [UserController::class, 'getAll'])->name('users.all');
            });

            ######################## End Users ########################

            ############################### Contact Routes ##############################
            Route::group(['middleware' => 'can:contacts'], function () {
                Route::get('contacts', [ContactController::class, 'index'])
                    ->name('contacts.index')
                    ->middleware(MarkNotificationAsRead::class);
                Route::get('contacts-get/{id}', [ContactController::class, 'getContactById'])->name('contacts.get');
            });
            ############################### End Contacts ##############################

            ############################### Sliders Routes ##############################
            Route::group(['middleware' => 'can:sliders'], function () {
                Route::get('sliders-all', [SliderController::class, 'getAll'])->name('sliders.all');
                Route::resource('sliders', SliderController::class);
            });
            ############################### End Sliders ################################

            ############################### Pages Routes #############################
            Route::group(['middleware' => 'can:pages'], function () {
                Route::resource('pages', PageController::class);
                Route::get('pages-all', [PageController::class, 'getAll'])->name('pages.all');
                Route::delete('/pages/{id}/delete-image', [PageController::class, 'deleteImage'])->name('pages.deleteImage');
            });
            Route::post('sumernoteimage', [UploadImageSummernoteController::class, 'index'])->name('sumernoteimage');

            ############################### End pages ################################

            ############################### orders Routes #############################
            Route::group(['middleware' => 'can:orders'], function () {
                Route::get('orders', [OrderController::class, 'index'])->name('orders.index');

                Route::get('orders/{id}', [OrderController::class, 'show'])
                    ->name('orders.show')
                    ->middleware(MarkNotificationAsRead::class);

                // ✅ الحالات الأربعة فقط (pending - delivered - completed - cancelled)
                Route::get('orders/markPending/{id}', [OrderController::class, 'markPending'])->name('orders.markPending');
                Route::get('orders/markDelivered/{id}', [OrderController::class, 'markDelivered'])->name('orders.markDelivered');
                Route::get('orders/markCompleted/{id}', [OrderController::class, 'markCompleted'])->name('orders.markCompleted');
                Route::get('orders/markCancelled/{id}', [OrderController::class, 'markCancelled'])->name('orders.markCancelled');
                Route::get('orders/markReturned/{id}', [OrderController::class, 'markReturned'])->name('orders.markReturned');

                Route::get('orders-get-all', [OrderController::class, 'getAll'])->name('orders.all');
            });
            ############################### End orders #############################


            ############################### Return Orders Routes #############################
// Route::group(['middleware' => 'can:orders'], function () {
//     Route::get('return-orders', [ReturnOrdersController::class, 'index'])->name('returnOrders.index');

//     Route::get('return-orders/{id}', [ReturnOrdersController::class, 'show'])
//         ->name('returnOrders.show');

//     Route::get('return-orders/markPending/{id}', [ReturnOrdersController::class, 'markPending'])
//         ->name('returnOrders.markPending');

//     Route::get('return-orders/markShipping/{id}', [ReturnOrdersController::class, 'markShipping'])
//         ->name('returnOrders.markShipping');

//     Route::get('return-orders/markReturned/{id}', [ReturnOrdersController::class, 'markReturned'])
//         ->name('returnOrders.markReturned');

//     Route::get('return-orders-get-all', [ReturnOrdersController::class, 'getAll'])
//         ->name('returnOrders.all');

//     Route::post('return-orders/store', [ReturnOrdersController::class, 'store'])
//     ->name('returnOrders.store');

// });

Route::group(['middleware' => 'can:orders'], function () {

    Route::get('return-orders', [ReturnOrdersController::class, 'index'])
        ->name('returnOrders.index');

    Route::get('return-orders-get-all', [ReturnOrdersController::class, 'getAll'])
        ->name('returnOrders.all');

    Route::post('return-orders/store', [ReturnOrdersController::class, 'store'])
        ->name('returnOrders.store');

    Route::get('return-orders/{id}/edit', [ReturnOrdersController::class, 'edit'])
        ->name('returnOrders.edit');

    Route::post('return-orders/{id}/update', [ReturnOrdersController::class, 'update'])
        ->name('returnOrders.update');

    Route::post('return-orders/{id}/update-products', [ReturnOrdersController::class, 'updateProducts'])
        ->name('returnOrders.updateProducts');

    Route::delete('return-orders/{id}', [ReturnOrdersController::class, 'destroy'])
        ->name('returnOrders.delete');

        Route::delete('return-orders/{id}', [ReturnOrdersController::class, 'destroy'])
        ->name('returnOrders.destroy');

});

############################### End Return Orders #############################


            ####################################### Settings Routes #######################################
            Route::controller(SettingController::class)
                ->prefix('settings')
                ->name('settings.')
                ->group(function () {
                    Route::get('/', 'index')->name('index');

                    Route::get('/general', 'general')->name('general')->middleware('can:manage-general-settings');
                    Route::post('/general/update', 'updateGeneral')->name('updateGeneral')->middleware('can:manage-general-settings');

                    Route::get('/shipping', 'shipping')->name('shipping.index')->middleware('can:manage-shipping-settings');
                    Route::put('/shipping/update', 'updateShipping')->name('shipping.update')->middleware('can:manage-shipping-settings');

                    Route::get('/payment', 'payment')->name('payment.index')->middleware('can:manage-paymob-settings');
                    Route::put('/payment/update', 'updatePayment')->name('payment.update')->middleware('can:manage-paymob-settings');

                    Route::get('/bannerads', 'Bannerads')->name('bannerads.index')->middleware('can:manage-banners');
                    Route::put('/bannerads/update', 'updateBannerAds')->name('bannerads.update')->middleware('can:manage-banners');

                    Route::get('/colorfonts', 'colorFonts')->name('colorfonts.index')->middleware('can:manage-colors-fonts');
                    Route::put('/colorfonts/update', 'updateColorFonts')->name('colorfonts.update')->middleware('can:manage-colors-fonts');

                    Route::get('/codesnipping', 'codeSnipping')->name('codesnipping.index')->middleware('can:manage-custom-codes');
                    Route::put('/codesnipping/update', 'updateCodeSnipping')->name('codesnipping.update')->middleware('can:manage-custom-codes');

                    Route::get('/headermenus', 'headerMenus')->name('headermenus.index')->middleware('can:manage-header-menu');
                    Route::put('/headermenus/update', 'updateHeaderMenus')->name('headermenus.update')->middleware('can:manage-header-menu');

                    Route::get('/footermenu', 'footermenu')->name('footermenu.index')->middleware('can:manage-footer-menu');
                    Route::put('/footermenu/update', 'updateFootermenu')->name('footermenu.update')->middleware('can:manage-footer-menu');

                    Route::get('/seo', 'seo')->name('seo.index')->middleware('can:manage-seo');
                    Route::get('/seo/{id}/edit', 'seoEdit')->name('seo.edit')->middleware('can:manage-seo');
                    Route::put('/seo/update/{id}', 'updateSeo')->name('seo.update')->middleware('can:manage-seo');

                    Route::get('/showandhidden', [SettingController::class, 'showAndHidden'])
                        ->name('showandhidden')
                        ->middleware('can:show-and-hidden');

                    Route::put('/showandhidden/update', [SettingController::class, 'updateShowAndHidden'])
                        ->name('showandhidden.update')
                        ->middleware('can:show-and-hidden');
                });

            ####################################### End Settings #######################################
        });

        Livewire::setUpdateRoute(function ($handle) {
            return Route::post('/livewire/update', $handle);
        });
    },
);
