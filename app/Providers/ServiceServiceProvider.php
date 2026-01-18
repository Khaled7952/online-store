<?php

namespace App\Providers;

use App\Services\Dashboard\Admins\AdminService;
use App\Services\Dashboard\Admins\IAdminService;
use App\Services\Dashboard\Attribute\AttributeService;
use App\Services\Dashboard\Attribute\IAttributeService;
use App\Services\Dashboard\Brand\BrandService;
use App\Services\Dashboard\Brand\IBrandService;
use App\Services\Dashboard\Categories\CategoryService;
use App\Services\Dashboard\Categories\ICategoryService;
use App\Services\Dashboard\Contacts\ContactService;
use App\Services\Dashboard\Contacts\IContactService;
use App\Services\Dashboard\Coupon\CouponService;
use App\Services\Dashboard\Coupon\ICouponService;
use App\Services\Dashboard\Order\IOrderService;
use App\Services\Dashboard\Order\OrderService;
use App\Services\Dashboard\Page\IPageService;
use App\Services\Dashboard\Page\PageService;
use App\Services\Dashboard\Product\IProductService;
use App\Services\Dashboard\Product\ProductService;
use App\Services\Dashboard\ReturnedOrders\IReturnedOrdersService;
use App\Services\Dashboard\ReturnedOrders\ReturnedOrdersService;
use App\Services\Dashboard\Setting\ISettingService;
use App\Services\Dashboard\Setting\SettingService;
use App\Services\Dashboard\Slider\ISliderService;
use App\Services\Dashboard\Slider\SliderService;
use App\Services\Dashboard\Users\IUsersServices;
use App\Services\Dashboard\Users\UsersServices;
use App\Services\Dashboard\World\IWorldService;
use App\Services\Dashboard\World\WorldService;
use App\Services\Website\Home\HomeService;
use App\Services\Website\Home\IHomeService;
use App\Services\Website\Product\IProductService as ProductIProductService;
use App\Services\Website\Product\ProductService as ProductProductService;
use Illuminate\Support\ServiceProvider;

class ServiceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(IAdminService::class, AdminService::class);
        $this->app->bind(IWorldService::class, WorldService::class);
        $this->app->bind(ICategoryService::class, CategoryService::class);
        $this->app->bind(IBrandService::class, BrandService::class);
        $this->app->bind(ICouponService::class, CouponService::class);
        $this->app->bind(IAttributeService::class, AttributeService::class);
        $this->app->bind(IProductService::class, ProductService::class);
        $this->app->bind(IUsersServices::class, UsersServices::class);
        $this->app->bind(IContactService::class, ContactService::class);
        $this->app->bind(ISliderService::class, SliderService::class);
        $this->app->bind(IPageService::class, PageService::class);
        $this->app->bind(ProductIProductService::class, ProductProductService::class);
        $this->app->bind(IHomeService::class, HomeService::class);
        $this->app->bind(IOrderService::class, OrderService::class);
        $this->app->bind(ISettingService::class, SettingService::class);
        $this->app->bind(IReturnedOrdersService::class, ReturnedOrdersService::class);

    }
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
    //
    }
}
