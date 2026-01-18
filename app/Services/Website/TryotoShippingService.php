<?php

namespace App\Services\Website;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\ShippingSetting;

class TryotoShippingService
{
    private $baseUrl;
    private $refreshToken;

    public function __construct()
    {
        $settings = ShippingSetting::where('is_active', 1)->where('shipping_provider', 'tryoto')->first();

        $this->baseUrl = $settings->api_base_url ?? 'https://staging.tryoto.com';
        $this->refreshToken = $settings->api_token ?? null;
    }

    /**
     * 🔑 جلب Access Token من Tryoto
     */
    private function getAccessToken(): ?string
    {
        try {
            $url = rtrim($this->baseUrl, '/') . '/rest/v2/refreshToken';

            Log::info('[Tryoto] Requesting token from URL: ' . $url);

            $response = Http::withoutVerifying()
                ->withHeaders(['Accept' => 'application/json'])
                ->post($url, [
                    'refresh_token' => $this->refreshToken,
                ]);

            $data = $response->json();

            if (!isset($data['access_token']) || empty($data['access_token'])) {
                //Log::error('[Tryoto] No access_token found', ['response' => $data]);
                return null;
            }

            Log::info('[Tryoto] Token retrieved successfully');
            return trim($data['access_token']);
        } catch (\Exception $e) {
            //Log::error('[Tryoto] getAccessToken exception', ['msg' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * 🚚 استرجاع كل أسعار الشحن من Tryoto
     */
    public function getAllRates(array $params): ?array
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            //Log::error('[Tryoto] No access token, aborting getAllRates');
            return null;
        }

        try {
            $url = rtrim($this->baseUrl, '/') . '/rest/v2/checkOTODeliveryFee';

            $payload = [
                'weight' => $params['weight'] ?? 3,
                'originCity' => trim($params['origin_city']),
                'destinationCity' => trim($params['destination_city']),
                'height' => $params['height'] ?? 30,
                'width' => $params['width'] ?? 30,
                'length' => $params['length'] ?? 30,
            ];

            Log::info('[Tryoto] Sending rate request', ['payload' => $payload]);

            $response = Http::withoutVerifying()
                ->withToken($accessToken)
                ->withHeaders(['Accept' => 'application/json'])
                ->post($url, $payload);

            $data = $response->json();

            if (!is_array($data)) {
                //Log::error('[Tryoto] Invalid response', ['body' => $response->body()]);
                return null;
            }

            Log::info('[Tryoto] getAllRates response', $data);

            if (empty($data['deliveryCompany'])) {
                Log::warning('[Tryoto] No deliveryCompany returned');
                return null;
            }

            // 🔄 نرتب الأسعار ونرجع أول 4 مع ترجمة المدة
            $sorted = collect($data['deliveryCompany'])
                ->sortBy(function ($item) {
                    $days = 999;
                    if (!empty($item['avgDeliveryTime']) && str_contains($item['avgDeliveryTime'], 'to')) {
                        [$min, $max] = explode('to', $item['avgDeliveryTime']);
                        $days = (int) filter_var($min, FILTER_SANITIZE_NUMBER_INT);
                    }
                    return [$item['price'], $days];
                })
                ->take(4)
                ->map(function ($item) {
                    $item['avgDeliveryTime'] = $this->translateDeliveryTime($item['avgDeliveryTime'] ?? '');
                    return $item;
                })
                ->values()
                ->toArray();

            return ['deliveryCompany' => $sorted];
        } catch (\Exception $e) {
            //Log::error('[Tryoto] getAllRates exception', ['msg' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * 🌐 ترجمة نص المدة (WorkingDays → أيام عمل)
     */
    private function translateDeliveryTime(string $time): string
    {
        if (empty($time)) {
            return __('website.default_delivery_time'); // من 3 إلى 7 أيام عمل
        }

        // نضيف مسافة قبل "to" لو مش موجودة عشان التنسيق يطلع مظبوط
        $time = preg_replace('/(\d)to(\d)/i', '$1 to $2', $time);

        // نبدّل الكلمات المطلوبة بالترجمة
        $translated = str_ireplace(['WorkingDays', 'WorkingDay', ' to '], [__('website.working_days_text'), __('website.working_days_text'), ' ' . __('website.to_text') . ' '], $time);

        return trim($translated);
    }

    public function createShipmentFromCart(array $address)
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return false;
        }

        $settings = \App\Models\ShippingSetting::where('is_active', 1)->where('shipping_provider', 'tryoto')->first();

        if (!$settings) {
            return false;
        }

        // جلب الكارت الحالي
        $cart = \App\Models\Cart::with('items.product.images')
            ->where('user_id', auth('web')->id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            Log::warning('[Tryoto] Cart is empty');
            return false;
        }


        // 🧾 عناصر الكارت
        $items = $cart->items
            ->map(function ($item) {
                return [
                    'productId' => (int) $item->product_id,
                    'name' => trim($item->product->name ?? 'Unknown Product'),
                    'price' => (float) $item->price,
                    'rowTotal' => (float) $item->price * (int) $item->quantity,
                    'quantity' => (int) $item->quantity,
                    'sku' => 'SKU-' . trim($item->product_id),
                    'image' => trim(optional($item->product->images->first())->image ?? ''),
                ];
            })
            ->toArray();

        // 💰 الإجمالي
        $subTotal = $cart->items->sum(fn($i) => $i->price * $i->quantity);
        $shippingPrice = $address['shipping_price'] ?? 0;

        // نجيب الضريبة من جدول settings
        $taxPercentage = \App\Models\Setting::value('tax_percentage') ?? 0;
        $taxAmount = ($subTotal * $taxPercentage) / 100;

        $total = $subTotal + $shippingPrice + $taxAmount;

        $totalWeight = $cart->items->sum(fn($item) => ($item->product->weight ?? 1) * $item->quantity);
        $totalLength = $cart->items->max(fn($item) => $item->product->length ?? 10);
        $totalWidth = $cart->items->max(fn($item) => $item->product->width ?? 10);
        $totalHeight = $cart->items->max(fn($item) => $item->product->height ?? 10);

        session(['tax_amount' => $taxAmount]);
        // 🚚 إعداد البيانات المرسلة
        // داخل payload في createShipmentFromCart:
        $fullAddress = trim(
    ($address['street'] ?? '') . ', ' .
    (session('order_city') ?? '') . ', ' .
    (session('order_governorate') ?? '') . ', ' .
    'السعودية'
);

        $payload = [
            'orderId' => session('current_order_id'),
            'createShipment' => true,
            'payment_method' => 'paid',
            'amount' => (float) $total,
            'amount_due' => 0,
            'currency' => 'SAR',
            'shippingAmount' => (float) $shippingPrice,
            'taxAmount' => (float) $taxAmount,
            'subtotal' => (float) $subTotal,
            'shippingNotes' => trim($address['note'] ?? ''),
            'packageWeight' => (float) $totalWeight,
            'packageLength' => (float) $totalLength,
            'packageWidth' => (float) $totalWidth,
            'packageHeight' => (float) $totalHeight,

            'packageCount' => max(1, $cart->items->count()),
            'orderDate' => now()->format('Y-m-d H:i:s'),
            // بيانات المرسل من جدول الإعدادات
            'senderName' => trim($settings->sender_name),
            'senderInformation' => [
                'senderId' => trim($settings->sender_id),
                'senderFullName' => trim($settings->sender_name),
                'senderMobile' => trim($settings->sender_phone),
                'senderEmail' => trim($settings->sender_email),
                'senderCountry' => trim($settings->sender_country),
                'senderCity' => trim($settings->sender_city),
                'senderBuildingNo' => trim($settings->sender_building_no),
                'senderPostcode' => trim($settings->sender_postcode),
                'senderStreet' => trim($settings->sender_street),
                'senderDistrict' => trim($settings->sender_district),
                'senderSecondaryAddressNumber' => trim($settings->sender_secondary_number),
                'senderAddressLine' => implode(', ', array_filter([trim($settings->sender_building_no), trim($settings->sender_street), trim($settings->sender_district), trim($settings->sender_postcode), trim($settings->sender_city)])),
                'lat' => (string) trim($settings->sender_lat),
                'lon' => (string) trim($settings->sender_lng),
            ],



            'customer' => [
                'name' => trim(($address['first_name'] ?? '') . ' ' . ($address['last_name'] ?? '')), // مطلوب نص واحد
                'email' => trim($address['user_email'] ?? ''),
                'mobile' => trim($address['user_phone'] ?? ''),
                'city' => trim(session('order_city') ),
                'governorate' => trim(session('order_governorate')),
                'address' => $fullAddress,
                'country' => 'SA',
            ],
            // المنتجات من الكارت
            'items' => $items,
        ];

        // 🔍 تسجيل البيانات في اللوج
        Log::info('[Tryoto] Sending createShipmentFromCart payload', $payload);

        $url = rtrim($this->baseUrl, '/') . '/rest/v2/createOrder';

        $response = Http::withoutVerifying()
            ->withToken($accessToken)
            ->withHeaders(['Accept' => 'application/json'])
            ->post($url, $payload);

        $data = $response->json();

        Log::info('[Tryoto] createShipmentFromCart response', ['data' => $data]);

        return $data;
    }
}
