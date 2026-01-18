<?php

namespace App\Livewire\Website\Checkout;

use App\Models\Cart;
use Livewire\Component;
use App\Models\City;
use App\Models\Governrate;
use App\Models\ShippingGovernorate;
use App\Models\ShippingSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Services\Website\TryotoShippingService;

class ShippingDetails extends Component
{
    public $governorateId, $cityId;
    public $governorates = [];

    public $shippingCompanies = []; // قائمة شركات الشحن (للشحن الخارجي)
    public $selectedCompanyId = null; // الشركة المختارة
    public $isExternal = false; // هل نوع الشحن خارجي أم داخلي

    public function mount()
    {
        $this->governorates = Governrate::where('is_active', 1)->get();
    }

    public function updatedGovernorateId()
{
    $this->cityId = null;
}


    /**
     * يتم تنفيذها عند تغيير المدينة
     */
    public function updatedCityId()
    {
        if (!$this->cityId) {
            Log::warning('[ShippingDetails] No city selected.');
            return;
        }

        $setting = ShippingSetting::where('is_active', 1)->first();

        if ($setting && $setting->shipping_provider === 'tryoto') {
            $this->handleExternalShipping($setting);
        } else {
            $this->handleInternalShipping();
        }
    }

    /**
     * 🏠 الشحن الداخلي
     */
    private function handleInternalShipping(): void
    {
        $this->isExternal = false;

        $shippingRecord = ShippingGovernorate::where('city_id', $this->cityId)->first();

        if ($shippingRecord) {
            $price = $shippingRecord->price;

            Cache::put('shipping_company', [
                'name' => 'Local Shipping',
                'price' => $price,
                'type' => 'internal',
            ]);

            $this->dispatch('shippingPriceUpdated', price: $price);
           // Log::info('[ShippingDetails] Internal shipping price applied.', ['price' => $price]);
        } else {
            Log::warning('[ShippingDetails] No internal shipping record found for city_id: ' . $this->cityId);
        }
    }

    /**
     * 🌍 الشحن الخارجي (Tryoto)
     */
    private function handleExternalShipping(ShippingSetting $setting): void
    {
        $city = City::find($this->cityId);
        if (!$city) {
           // Log::error('[ShippingDetails] City not found for ID: ' . $this->cityId);
            return;
        }

       // Log::info('[ShippingDetails] Requesting Tryoto shipping for city: ' . $city->name);

        $cart = Cart::with('items.product')
        ->where('user_id', auth()->id())
        ->first();

    $totalWeight = 0;
    $totalLength = 0;
    $totalWidth = 0;
    $totalHeight = 0;

    foreach ($cart->items as $item) {
        $product = $item->product;
        $qty = $item->quantity;

        $totalWeight += ($product->weight ?? 1) * $qty;
        $totalLength += ($product->length ?? 1) * $qty;
        $totalWidth  += ($product->width  ?? 1) * $qty;
        $totalHeight += ($product->height ?? 1) * $qty;
    }

        $shippingService = new TryotoShippingService();
        $result = $shippingService->getAllRates([
        'origin_city' => $setting->sender_city ,
        'destination_city' => $city->name,
        'weight' => $totalWeight,
        'length' => $totalLength,
        'width'  => $totalWidth,
        'height' => $totalHeight,
        ]);

        if ($result && isset($result['deliveryCompany'])) {
            $companies = collect($result['deliveryCompany'])
                ->sortBy('price')
                ->take(4)
                ->map(function ($item) {
                    return [
                        'id' => $item['deliveryOptionId'],
                        'name' => $item['deliveryCompanyName'],
                        'price' => $item['price'],
                        'deliveryTime' => $item['avgDeliveryTime'] ?? __('website.default_delivery_time'),
                        'logo' => $item['logo'] ?? '',
                        'type' => $item['serviceType'] ?? 'unknown',
                    ];
                })
                ->values()
                ->toArray();

            $this->shippingCompanies = $companies;
            $this->isExternal = true;

            // اختار أول شركة افتراضيًا
            if (!empty($companies)) {
                $this->selectCompany(0);
            }
            $this->dispatch('shippingCompaniesUpdated', companies: $companies);

           // Log::info('[ShippingDetails] External shipping companies retrieved.', ['count' => count($companies)]);
        } else {
            Log::warning('[ShippingDetails] No shipping rate returned from Tryoto API.');
        }
    }

    /**
     * ✅ اختيار شركة شحن من القائمة
     */
    public function selectCompany($index)
    {
        if (!isset($this->shippingCompanies[$index])) {
            Log::warning('[ShippingDetails] Invalid company index selected: ' . $index);
            return;
        }

        $selected = $this->shippingCompanies[$index];
        $this->selectedCompanyId = $selected['id'];

        // نخزنها في الـ Session
        session()->forget('selected_shipping');

// بعدين خزّن الجديدة
session([
    'selected_shipping' => [
        'id' => $selected['id'],
        'name' => $selected['name'],
        'price' => $selected['price'],
        'deliveryTime' => $selected['deliveryTime'],
        'type' => $selected['serviceType'] ?? 'external',
    ]
]);

        // تحديث السعر في الـ Order Summary
        $this->dispatch('shippingPriceUpdated', price: $selected['price']);

    //    Log::info('[ShippingDetails] Selected company updated.', [
    //         'company' => $selected['name'],
    //         'price' => $selected['price']
    //     ]);
    }

    public function render()
    {
        return view('livewire.website.checkout.shipping-details', [
            'country_name' => 'السعودية - Saudi Arabia',
            'governorates' => $this->governorates,
            'cities' => $this->governorateId
                ? City::where('governorate_id', $this->governorateId)->get()
                : [],
        ]);
    }
}
