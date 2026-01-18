<?php

namespace App\Providers;

use App\Models\BannerSettings;
use App\Models\Category;
use App\Models\CodeSnipping;
use App\Models\ColorFonts;
use App\Models\FooterMenu;
use App\Models\HeaderMenu;
use App\Models\SeoSetting;
use App\Models\Setting;
use App\Models\ShippingSetting;
use App\Models\ShowAndHidden;
use Illuminate\Support\ServiceProvider;

class ViewDataServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $globalSettings = cache()->rememberForever('global_settings', fn() => Setting::first());

        view()->share([
            'global_settings' => $globalSettings,
        ]);

        view()->composer('dashboard.*', function ($view) {
            view()->share([]);
        });

        view()->composer('website.*', function ($view) {
            $shippingSettings = cache()->rememberForever('global_shipping', fn() => ShippingSetting::first());
            $showandhidden = cache()->rememberForever('global_showandhidden', fn() => ShowAndHidden::first());
            $colorFonts = cache()->rememberForever('global_color_fonts', fn() => ColorFonts::first());
            $codeSnipping = cache()->rememberForever('global_code_snipping', fn() => CodeSnipping::first());
            $headerMenus = cache()->rememberForever('header_menu', fn() => HeaderMenu::with('activeChildren')->active()->whereNull('parent_id')->orderBy('order')->get());
            $bannerSettings = cache()->rememberForever('global_banner_settings', fn() => BannerSettings::first());
            $banners = $bannerSettings?->banners ?? [];
            $categories = Category::active()->whereNull('parent')->with('children')->get();

            $footerMenu = cache()->rememberForever('global_footer_menu', fn() => FooterMenu::first());
            $globalSeo = cache()->rememberForever('global_seo', fn() => SeoSetting::all()->keyBy(fn($item) => strtolower($item->getTranslation('page_name', 'en'))));

            view()->share([
                'global_categories' => $categories,
                'global_shipping' => $shippingSettings,
                'global_color_fonts' => $colorFonts,
                'global_code_snipping' => $codeSnipping,
                'header_menu' => $headerMenus,
                'global_banners' => $banners,
                'global_footer_menu' => $footerMenu,
                'global_seo' => $globalSeo,
                'showandhidden' => $showandhidden,
            ]);
        });
    }
}
