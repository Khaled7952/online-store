<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\GeneralSettingRequest;
use App\Http\Requests\PaymobRequest;
use App\Http\Requests\UpdateShippingRequest;
use App\Models\BannerSettings;
use App\Models\CodeSnipping;
use App\Models\ColorFonts;
use App\Models\FooterMenu;
use App\Models\HeaderMenu;
use App\Models\PaymobSetting;
use App\Models\SeoSetting;
use App\Models\Setting;
use App\Models\ShippingSetting;
use App\Models\ShowAndHidden;
use App\Services\Dashboard\Setting\ISettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SettingController extends Controller
{
    protected $iSettingService;

    public function __construct(ISettingService $iSettingService)
    {
        $this->iSettingService = $iSettingService;
    }
    //Main Pages For Cart
    public function index()
    {
        return view('dashboard.settings.index');
    }

    //General Setting
    public function general()
    {
        $setting = Setting::first();

        if (!$setting) {
            $setting = Setting::create([
                'company_name' => ['en' => 'M', 'ar' => 'م'],
            ]);
        }

        return view('dashboard.settings.general', compact('setting'));
    }

    public function updateGeneral(GeneralSettingRequest $request)
    {
        $setting = Setting::first();

        if (!$setting) {
            Session::flash('error', __('dashboard.error_msg'));
            return redirect()->back();
        }

        $data = $request->validated();

        $this->iSettingService->updateGeneral($setting, $data);
         cache()->forget('global_settings');

        return redirect()->route('dashboard.settings.index')->with('success', __('dashboard.success_msg'));
    }

    public function shipping()
    {
        $shipping = ShippingSetting::first();

        if (!$shipping) {
            $shipping = ShippingSetting::create([
                'sender_id' => 'DEFAULT_SENDER_ID',
                'sender_name' => 'M',
                'sender_phone' => '+966500000000',
                'sender_country' => 'SA',
                'sender_city' => 'Riyadh',
                'sender_street' => 'King Fahd Road',
                'shipping_provider' => 'tryoto',
                'is_active' => true,
            ]);
        }

        return view('dashboard.settings.shipping', compact('shipping'));
    }

    public function updateShipping(UpdateShippingRequest $request)
    {
        $shipping = ShippingSetting::first();

        if (!$shipping) {
            Session::flash('error', __('dashboard.error_msg'));
            return redirect()->back();
        }

        $data = $request->validated();

        $this->iSettingService->updateShipping($shipping, $data);
        cache()->forget('global_shipping');

        return redirect()->route('dashboard.settings.index')->with('success', __('dashboard.success_msg'));
    }

    public function payment()
    {
        $payment = PaymobSetting::first();

        if (!$payment) {
            $payment = PaymobSetting::create([
                'status' => 'test',
                'base_url' => 'https://ksa.paymob.com',
            ]);
        }

        return view('dashboard.settings.payment', compact('payment'));
    }

    public function updatePayment(PaymobRequest $request)
    {
        $payment = PaymobSetting::first();

        if (!$payment) {
            Session::flash('error', __('dashboard.error_msg'));
            return redirect()->back();
        }

        $data = $request->validated();

        $this->iSettingService->updatePayment($payment, $data);

        return redirect()->route('dashboard.settings.index')->with('success', __('dashboard.success_msg'));
    }

    public function bannerads()
    {
        $banners = BannerSettings::first();

        if (!$banners) {
            $banners = BannerSettings::create([
                'banners' => [],
            ]);
        }

        return view('dashboard.settings.bannerads', compact('banners'));
    }

    public function updateBannerAds(Request $request)
    {
        $banners = BannerSettings::first();

        if (!$banners) {
            Session::flash('error', __('dashboard.error_msg'));
            return redirect()->back();
        }
    $request->validate([
        'banners.*.image_ar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        'banners.*.image_en' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        'banners.*.url_ar'   => ['nullable', 'string', 'max:255'],
        'banners.*.url_en'   => ['nullable', 'string', 'max:255'],
    ]);

        $data = $request->all();

        $this->iSettingService->adsBanner($banners, $data);
        cache()->forget('global_banner_settings');

        return redirect()->route('dashboard.settings.index')->with('success', __('dashboard.success_msg'));
    }

    public function colorFonts()
    {
        $colorFonts = ColorFonts::first();

        if (!$colorFonts) {
            $colorFonts = ColorFonts::create([
                'styles_ar' => '',
                'styles_en' => '',
            ]);
        }

        return view('dashboard.settings.colorfonts', compact('colorFonts'));
    }

    public function updateColorFonts(Request $request)
    {
        $colorFonts = ColorFonts::first();

        if (!$colorFonts) {
            Session::flash('error', __('dashboard.error_msg'));
            return redirect()->back();
        }

        $data = $request->validate([
            'styles_ar' => 'nullable|string',
            'styles_en' => 'nullable|string',
        ]);

        $this->iSettingService->updateColorFonts($colorFonts, $data);
        cache()->forget('global_color_fonts');

        return redirect()->route('dashboard.settings.index')->with('success', __('dashboard.success_msg'));
    }

    public function codeSnipping()
    {
        $snipping = CodeSnipping::first();

        if (!$snipping) {
            $snipping = CodeSnipping::create([
                'header_code' => '',
                'body_code' => '',
                'footer_code' => '',
            ]);
        }

        return view('dashboard.settings.codesnipping', compact('snipping'));
    }

    public function updateCodeSnipping(Request $request)
    {
        $snipping = CodeSnipping::first();

        if (!$snipping) {
            Session::flash('error', __('dashboard.error_msg'));
            return redirect()->back();
        }

        $data = $request->validate([
            'header_code' => 'nullable|string',
            'body_code' => 'nullable|string',
            'footer_code' => 'nullable|string',
        ]);

        $this->iSettingService->updateCodeSnipping($snipping, $data);
         cache()->forget('global_code_snipping');

        return redirect()->route('dashboard.settings.index')->with('success', __('dashboard.success_msg'));
    }

    public function headerMenus()
    {
        $menus = $this->iSettingService->getHeaderMenus();
        return view('dashboard.settings.header_menu', compact('menus'));
    }

    public function updateHeaderMenus(Request $request)
    {
        $data = $request->validate([
            'menus' => 'required|array',

            'menus.*.ar' => 'required|string|max:255',
            'menus.*.en' => 'required|string|max:255',

            'menus.*.url' => 'required|string|max:255',
            'menus.*.target' => 'required|in:_self,_blank',
            'menus.*.order' => 'nullable|integer',
            'menus.*.is_active' => 'nullable|in:0,1',
            'menus.*.children_json' => 'nullable|string',
        ]);

        $this->iSettingService->updateHeaderMenus($data['menus']);
        cache()->forget('header_menu');

        return redirect()->back()->with('success', __('dashboard.success_msg'));
    }

    public function footermenu()
    {
        $footer = FooterMenu::first();

        if (!$footer) {
            $footer = FooterMenu::create([
                'part_one_name' => ['ar' => '', 'en' => ''],
                'part_two_name' => ['ar' => '', 'en' => ''],
                'part_one_links' => [],
                'part_two_links' => [],
            ]);
        }

        return view('dashboard.settings.footer_menu', compact('footer'));
    }

    public function updateFootermenu(Request $request)
    {
        $footer = FooterMenu::first();

        if (!$footer) {
            Session::flash('error', __('dashboard.error_msg'));
            return redirect()->back();
        }

        $data = $request->validate([
            'part_one_name.ar' => 'required|string|max:255',
            'part_one_name.en' => 'nullable|string|max:255',
            'part_two_name.ar' => 'required|string|max:255',
            'part_two_name.en' => 'nullable|string|max:255',

            'part_one_links' => 'nullable|array',
            'part_one_links.*.ar' => 'nullable|string|max:255',
            'part_one_links.*.en' => 'nullable|string|max:255',
            'part_one_links.*.url' => 'nullable|string|max:255',

            'part_two_links' => 'nullable|array',
            'part_two_links.*.ar' => 'nullable|string|max:255',
            'part_two_links.*.en' => 'nullable|string|max:255',
            'part_two_links.*.url' => 'nullable|string|max:255',
        ]);

        $this->iSettingService->updateFooterMenu($footer, $data);
        cache()->forget('global_footer_menu');

        return redirect()->route('dashboard.settings.index')->with('success', __('dashboard.success_msg'));
    }

    public function seo()
    {
        $seo = SeoSetting::all();

        if (!$seo) {
            $seo = SeoSetting::create([
                'page_name' => ['ar' => '', 'en' => ''],
                'meta_title' => ['ar' => '', 'en' => ''],
                'meta_description' => ['ar' => '', 'en' => ''],
                'meta_keywords' => ['ar' => '', 'en' => ''],
            ]);
        }

        return view('dashboard.settings.seoindex', compact('seo'));
    }

    public function seoEdit($id)
    {
        $seo = SeoSetting::findOrFail($id);
        return view('dashboard.settings.seoedit', compact('seo'));
    }

    public function updateSeo(Request $request, $id)
    {
        $seo = SeoSetting::findOrFail($id);

        if (!$seo) {
            Session::flash('error', __('dashboard.error_msg'));
            return redirect()->back();
        }

        $data = $request->validate([
            'page_name.ar' => 'required|string|max:255',
            'page_name.en' => 'nullable|string|max:255',
            'meta_title.ar' => 'nullable|string|max:80',
            'meta_title.en' => 'nullable|string|max:80',
            'meta_description.ar' => 'nullable|string|max:175',
            'meta_description.en' => 'nullable|string|max:175',
            'meta_keywords.ar' => 'nullable|string|max:200',
            'meta_keywords.en' => 'nullable|string|max:200',
        ]);

        $this->iSettingService->updateSeo($seo, $data);
        cache()->forget('global_seo');

        return redirect()->route('dashboard.settings.seo.index')->with('success', __('dashboard.success_msg'));
    }

    public function showAndHidden()
    {
        $item = ShowAndHidden::first();

        if (!$item) {
            $item = ShowAndHidden::create([
                'categories_in_menu' => true,
                'categories' => true,
                'brands' => true,
                'new_arrival' => true,
                'offers' => true,
                'flash_offers' => true,
                'video' => true,
                'features' => true,
                'language' => true,
                'ads' => true,
                'best_seller' => true,
            ]);
        }

        return view('dashboard.settings.showandhidden', compact('item'));
    }

    public function updateShowAndHidden(Request $request)
    {
        $item = ShowAndHidden::first();

        if (!$item) {
            Session::flash('error', __('dashboard.error_msg'));
            return redirect()->back();
        }

        $data = $request->validate([
            'categories_in_menu' => 'required|in:0,1',
            'categories' => 'required|in:0,1',
            'brands' => 'required|in:0,1',
            'new_arrival' => 'required|in:0,1',
            'offers' => 'required|in:0,1',
            'flash_offers' => 'required|in:0,1',
            'video' => 'required|in:0,1',
            'features' => 'required|in:0,1',
            'language' => 'required|in:0,1',
            'ads' => 'required|in:0,1',
            'best_seller' => 'required|in:0,1',
        ]);

        $this->iSettingService->updateShowAndHidden($item, $data);
        cache()->forget('global_showandhidden');

        return redirect()->route('dashboard.settings.index')->with('success', __('dashboard.success_msg'));
    }
}
