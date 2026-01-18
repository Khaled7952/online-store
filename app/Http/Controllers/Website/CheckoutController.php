<?php

namespace App\Http\Controllers\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderShippingRequest;
use App\Mail\SendInvoiceMail;
use App\Models\Admin;
use App\Models\Setting;
use App\Notifications\CreateOrderNotification;
use App\Notifications\SendSmsAfterPayment;
use App\Services\Website\OrderService;
use App\Services\Website\PayMobService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    protected $orderService, $payMobService;

    public function __construct(OrderService $orderService, PayMobService $payMobService)
    {
        $this->orderService = $orderService;
        $this->payMobService = $payMobService;
    }

    public function showCheckoutPage()
    {
        return view('website.checkout');
    }

    public function checkout(OrderShippingRequest $request)
    {
        $shipping = $request->validated();
        $shippingCompany = session('selected_shipping');

        if (!$shippingCompany || empty($shippingCompany['name'])) {
            return redirect()->back()->with('error', __('website.select_shipping_company_first'));
        }

        $check = $this->orderService->checkCartQuantities();
        if ($check !== true) {
            return redirect()->back()->with('error', $check);
        }

        $invoiceValue = session('final_totalpayment');
        if ($invoiceValue < 1 || $invoiceValue == null) {
            return redirect()->back()->with('error', __('website.cart_is_empty'));
        }

        $orderId = 'ORD-' . strtoupper(substr(uniqid(), -6)) . mt_rand(10, 99);
        session(['current_order_id' => $orderId]);

        session([
            'checkout_address' => $shipping,
            'selected_shipping' => $shippingCompany,
            'final_total' => $invoiceValue,
        ]);

        Log::info('[PAYMOB] Creating payment URL', ['order_id' => $orderId, 'amount' => $invoiceValue]);

        $payment = $this->payMobService->createPaymentUrl(
            $invoiceValue,
            $shipping['user_email'],
            $shipping,
            $orderId
        );

        if (!$payment['status']) {
            Log::error('[PAYMOB ERROR]', ['response' => $payment]);
            return redirect()->back()->with('error', __('website.payment_page_failed') . ': ' . $payment['message']);
        }

        Log::info('[PAYMOB] Payment URL created successfully', ['url' => $payment['url']]);
        return redirect()->away($payment['url']);
    }

    public function success(Request $request)
    {
        $verify = $this->payMobService->verifyPayment($request->all());
        if (!$verify['status']) {
            return redirect()->route('website.checkout.error');
        }

        $address = session('checkout_address');
        $shippingCompany = session('selected_shipping');
        $finalTotal = session('final_total');

        if (!$address || !$shippingCompany) {
            return redirect()->route('website.cart.index')->with('error', __('website.session_expired'));
        }

        $order = $this->orderService->createOrder(array_merge($address, [
            'shipping_price' => $shippingCompany['price'],
            'shipping_company' => $shippingCompany['name'],
            'shipping_company_phone' => $shippingCompany['type'] ?? null,
            'tax_amount' => session('tax_amount', 0),
        ]));

        if (!$order) {
            return redirect()->route('website.cart.index')->with('error', __('website.order_creation_failed'));
        }

        $tryoto = app(\App\Services\Website\TryotoShippingService::class);
        $response = $tryoto->createShipmentFromCart($address);

        if (isset($response['success']) && $response['success'] === true) {
            $order->update(['shipment_id' => $response['otoId'] ?? null]);
        }

        $this->orderService->deductQuantitiesAfterPayment($order);
        $this->orderService->linkUserWithCouponIfUsed($order);

        $cart = \App\Models\Cart::where('user_id', auth('web')->id())->first();
        if ($cart) {
            $this->orderService->clearUserCart($cart);
        }

        $roles = ['superadmin', 'admin', 'seller'];
        $admins = Admin::whereHas('roles', function ($query) use ($roles) {
            $query->whereIn('name', $roles);
        })->get();

        foreach ($admins as $admin) {
            $admin->notify(new CreateOrderNotification($order));
        }

        $notification = new SendSmsAfterPayment($order->order_id, $order->user_phone, app()->getLocale());
        $tempUser = (object) ['mobile' => $order->user_phone];
        $notification->toSms($tempUser);

        $this->orderService->generateInvoice($order);
        $pdfPath = public_path('uploads/invoices/invoice-' . $order->order_id . '.pdf');

        $global_settings = Setting::first();
        $adminEmail = $global_settings->email ?? 'test@gmail.com';

        if (file_exists($pdfPath)) {
            Mail::to($order->user_email)->queue(new SendInvoiceMail($order->order_id, $pdfPath, app()->getLocale(), false));
            Mail::to($adminEmail)->queue(new SendInvoiceMail($order->order_id, $pdfPath, app()->getLocale(), true));
        }

        session()->forget(['checkout_address', 'selected_shipping', 'final_total']);

        return view('website.checkout-success', compact('order'))
            ->with('success', __('website.order_created_successfully', [
                'shipment_id' => $order->shipment_id ?? __('website.not_available'),
            ]));
    }

  public function error()
{
    return view('website.checkout-error')->with('error', __('website.payment_failed'));
}

}
