<?php

namespace App\Services\Website;

use App\Models\PaymobSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayMobService
{
    protected $baseUrl;
    protected $apiKey;
    protected $integrationId;

    public function __construct()
    {
        $settings = PaymobSetting::first();

        if (!$settings) {
            throw new \Exception('Paymob settings not found in database');
        }

        $this->baseUrl = rtrim($settings->base_url, '/');
        $this->apiKey = $settings->api_key;
        $this->integrationId = $settings->integration_id;
    }

    private function authenticate()
    {
        $response = Http::post("{$this->baseUrl}/api/auth/tokens", [
            'api_key' => $this->apiKey,
        ]);

        if (!$response->successful()) {
            throw new \Exception('Authentication with Paymob failed.');
        }

        return $response->json()['token'];
    }

    private function createOrder($authToken, $amount, $customerData, $orderId)
    {
        $response = Http::withToken($authToken)->post("{$this->baseUrl}/api/ecommerce/orders", [
            'merchant_order_id' => $orderId,
            'amount_cents' => intval($amount * 100),
            'currency' => 'SAR',
            'delivery_needed' => false,
            'items' => [],
            'shipping_data' => [
                'email' => $customerData['user_email'] ?? 'N/A',
                'first_name' => $customerData['first_name'] ?? 'Customer',
                'last_name' => $customerData['last_name'] ?? 'User',
                'phone_number' => $customerData['user_phone'] ?? '0000000000',
                'street' => $customerData['street'] ?? 'N/A',
                'city' => $customerData['city'] ?? 'Riyadh',
                'country' => $customerData['country'] ?? 'Saudi Arabia',
                'state' => $customerData['governorate'] ?? 'Riyadh',
            ],
        ]);

        if (!$response->successful()) {
            throw new \Exception('Creating order in Paymob failed.');
        }

        return $response->json()['id'];
    }

    private function generatePaymentKey($authToken, $orderId, $amount, $customerData)
    {
        $response = Http::withToken($authToken)->post("{$this->baseUrl}/api/acceptance/payment_keys", [
            'amount_cents' => intval($amount * 100),
            'currency' => 'SAR',
            'order_id' => $orderId,
            'integration_id' => $this->integrationId,
            'billing_data' => [
                'email' => $customerData['user_email'] ?? 'N/A',
                'first_name' => $customerData['first_name'] ?? 'Customer',
                'last_name' => $customerData['last_name'] ?? 'User',
                'phone_number' => $customerData['user_phone'] ?? '0000000000',
                'apartment' => 'N/A',
                'floor' => 'N/A',
                'street' => $customerData['street'] ?? 'N/A',
                'building' => 'N/A',
                'city' => $customerData['city'] ?? 'Riyadh',
                'country' => $customerData['country'] ?? 'Saudi Arabia',
                'state' => $customerData['governorate'] ?? 'Riyadh',
            ],
            'redirect_url' => route('website.checkout.success'),
            'error_url' => route('website.checkout.error'),
        ]);

        if (!$response->successful()) {
            throw new \Exception('Generating payment key failed.');
        }

        return $response->json()['token'];
    }

    public function createPaymentUrl($amount, $email, $customerData = [], $orderId = null)
    {
        try {
            Log::info('[PAYMOB] Starting Payment Flow', [
                'amount' => $amount,
                'email' => $email,
                'order_id' => $orderId,
            ]);

            $authToken = $this->authenticate();
            $paymobOrderId = $this->createOrder($authToken, $amount, $customerData, $orderId);
            $paymentKey = $this->generatePaymentKey($authToken, $paymobOrderId, $amount, $customerData);

            $iframeUrl = "{$this->baseUrl}/api/acceptance/iframes/{$this->getIframeId()}?payment_token={$paymentKey}";

            Log::info('[PAYMOB] Payment URL Generated', ['url' => $iframeUrl]);

            return [
                'status' => true,
                'url' => $iframeUrl,
            ];
        } catch (\Exception $e) {
            Log::error('[PAYMOB ERROR]', ['message' => $e->getMessage()]);
            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    private function getIframeId()
    {
        $settings = PaymobSetting::first();
        return $settings->iframe_id ?? '';
    }

    public function verifyPayment($request)
{
    $settings = PaymobSetting::first();
    $hmac = $settings->hmac ?? null;

    if (!$hmac) {
        return ['status' => false, 'message' => 'Missing HMAC key.'];
    }

    $fields = [
        'amount_cents', 'created_at', 'currency', 'error_occured',
        'has_parent_transaction', 'id', 'integration_id', 'is_3d_secure',
        'is_auth', 'is_capture', 'is_refunded', 'is_standalone_payment',
        'is_voided', 'order', 'owner', 'pending',
        'source_data_pan', 'source_data_sub_type', 'source_data_type', 'success',
    ];

    $concatenated = '';
    foreach ($fields as $field) {
        $concatenated .= isset($request[$field]) ? $request[$field] : '';
    }

    $calculatedHmac = hash_hmac('sha512', $concatenated, $hmac);

    if (hash_equals($calculatedHmac, $request['hmac'] ?? '')) {
        if (($request['success'] ?? 'false') === 'true') {
            Log::info('[PAYMOB VERIFY] Payment successful', ['transaction_id' => $request['id']]);
            return [
                'status' => true,
                'transaction_id' => $request['id'],
                'amount' => ($request['amount_cents'] ?? 0) / 100,
                'currency' => $request['currency'] ?? 'SAR',
            ];
        }

        Log::warning('[PAYMOB VERIFY] Payment not successful', ['request' => $request]);
        return ['status' => false, 'message' => 'Payment not successful.'];
    }

    Log::warning('[PAYMOB VERIFY] HMAC failed', [
        'expected' => $calculatedHmac,
        'received' => $request['hmac'] ?? '',
    ]);

    return ['status' => false, 'message' => 'HMAC verification failed.'];
}

}
