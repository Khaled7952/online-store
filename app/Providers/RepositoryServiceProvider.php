<?php

namespace App\Providers;

use App\Repositories\Base\BaseRepository;
use App\Repositories\Base\IBaseRepositoryInterface;
use App\Repositories\Dashboard\Admins\AdminRepository;
use App\Repositories\Dashboard\Admins\IAdminRepository;
use App\Repositories\Dashboard\Attribute\AttributeRepository;
use App\Repositories\Dashboard\Attribute\IAttributeRepository;
use App\Repositories\Dashboard\AttributeValue\AttributeValueRepository;
use App\Repositories\Dashboard\AttributeValue\IAttributeValueRepository;
use App\Repositories\Dashboard\Brand\BrandRepository;
use App\Repositories\Dashboard\Brand\IBrandRepository;
use App\Repositories\Dashboard\Categories\CategoryRepository;
use App\Repositories\Dashboard\Categories\ICategoryRepository;
use App\Repositories\Dashboard\Contacts\ContactRepository;
use App\Repositories\Dashboard\Contacts\IContactRepository;
use App\Repositories\Dashboard\Coupon\CouponRepository;
use App\Repositories\Dashboard\Coupon\ICouponRepository;
use App\Repositories\Dashboard\Order\IOrderRepository;
use App\Repositories\Dashboard\Order\OrderRepository;
use App\Repositories\Dashboard\Page\IPageRepository;
use App\Repositories\Dashboard\Page\PageRepository;
use App\Repositories\Dashboard\Product\IProductRepository;
use App\Repositories\Dashboard\Product\ProductRepository;
use App\Repositories\Dashboard\ReturnedOrders\IReturnedOrdersRepository;
use App\Repositories\Dashboard\ReturnedOrders\ReturnedOrdersRepository;
use App\Repositories\Dashboard\Setting\ISettingRepository;
use App\Repositories\Dashboard\Setting\SettingRepository;
use App\Repositories\Dashboard\Slider\ISliderRepository;
use App\Repositories\Dashboard\Slider\SliderRepository;
use App\Repositories\Dashboard\Users\IUsersRepository;
use App\Repositories\Dashboard\Users\UsersRepository;
use App\Repositories\Dashboard\World\IWorldRepository;
use App\Repositories\Dashboard\World\WorldRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(IBaseRepositoryInterface::class,BaseRepository::class);
        $this->app->bind(IAdminRepository::class, AdminRepository::class);
        $this->app->bind(IWorldRepository::class, WorldRepository::class);
        $this->app->bind(ICategoryRepository::class, CategoryRepository::class);
        $this->app->bind(IBrandRepository::class, BrandRepository::class);
        $this->app->bind(ICouponRepository::class, CouponRepository::class);
        $this->app->bind(IAttributeRepository::class, AttributeRepository::class);
        $this->app->bind(IAttributeValueRepository::class, AttributeValueRepository::class);
        $this->app->bind(IProductRepository::class, ProductRepository::class);
        $this->app->bind(IUsersRepository::class, UsersRepository::class);
        $this->app->bind(IContactRepository::class, ContactRepository::class);
        $this->app->bind(ISliderRepository::class, SliderRepository::class);
        $this->app->bind(IPageRepository::class, PageRepository::class);
        $this->app->bind(IOrderRepository::class, OrderRepository::class);
        $this->app->bind(ISettingRepository::class, SettingRepository::class);
        $this->app->bind(IReturnedOrdersRepository::class, ReturnedOrdersRepository::class);



    }
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
