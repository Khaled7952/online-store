<?php

namespace App\Services\Website;

use App\Models\Cart;
use App\Models\City;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Governrate;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function getInvoiceValue($address)
    {
        $governorateName = $this->getLocationName(Governrate::class, $address['governorate_id']);
        $cart = $this->getUserCart();

        if (!$cart || $cart->items->isEmpty()) {
            return null;
        }

        $subTotal = $cart->items->sum(fn($item) => $item->price * $item->quantity);
        $shippingPrice = $address['shipping_price'] ?? 0;

        if ($cart->coupon) {
            $coupon = Coupon::valid()
                ->where('code_coupon', trim($cart->coupon))
                ->first();
            if ($coupon) {
                $subTotal -= ($subTotal * $coupon->discount_precentage) / 100;
            }
        }

        return $subTotal + $shippingPrice;
    }

    public function createTransaction($data, $orderId)
    {
        return Transaction::create([
            'user_id' => Auth::guard('web')->user()->id,
            'order_id' => $orderId,
            'transaction_id' => $data['Data']['InvoiceId'] ?? null,
            'payment_method' => 'Payment',
        ]);
    }

    public function checkCartQuantities(): bool|string
    {
        $cart = $this->getUserCart();

        if (!$cart || $cart->items->isEmpty()) {
            return __('website.cart_empty');
        }

        foreach ($cart->items as $item) {
            $product = $item->product;
            if (!$product) {
                return __('website.product_unavailable');
            }

            if ($product->manage_stock == 0) {
                continue;
            }

            if ($item->product_variant_id == null) {
                if ($product->quantity < $item->quantity) {
                    return __('website.quantity_unavailable', ['product' => $product->name]);
                }
            } else {
                $variant = $product->variants()->where('id', $item->product_variant_id)->first();

                if ($variant && $variant->manage_stock == 0) {
                    continue;
                }

                if (!$variant || $variant->quantity < $item->quantity) {
                    return __('website.variant_unavailable', ['product' => $product->name]);
                }
            }
        }

        return true;
    }

    public function createOrder(array $address): ?Order
    {
        $countryName = $address['country_name'] ?? 'السعودية';
        $governorateName = $this->getLocationName(Governrate::class, $address['governorate_id']);
        $cityName = $this->getLocationName(City::class, $address['city_id']);

        session([
            'order_country' => $countryName,
            'order_governorate' => $governorateName,
            'order_city' => $cityName,
        ]);

        if (!$countryName || !$governorateName || !$cityName) {
            return null;
        }

        $cart = $this->getUserCart();
        if (!$cart || $cart->items->isEmpty()) {
            return null;
        }

        // $subTotal = $cart->items->sum(fn($item) => $item->price * $item->quantity);
        // $shippingPrice = $address['shipping_price'] ?? 0;
        // $taxAmount = $address['tax_amount'] ?? 0;
        // $totalPrice = $subTotal + $shippingPrice + $taxAmount;

        $subTotal = session('subtotal');
        $discount = session('discount');
        $shippingPrice = session('shipping_price');
        $taxAmount = session('tax_amount');
        $totalPrice = session('final_totalpayment');

        $orderId = session('current_order_id');
        if (!$orderId) {
            $orderId = 'ORD-' . strtoupper(substr(uniqid(), -6)) . mt_rand(10, 99);
            session(['current_order_id' => $orderId]);
        }

        $order = Order::create([
            'order_id' => $orderId,
            'user_id' => auth('web')->id(),
            'user_name' => $address['first_name'] . ' ' . $address['last_name'],
            'user_phone' => $address['user_phone'],
            'user_email' => $address['user_email'],
            'country' => $countryName,
            'governorate' => $governorateName,
            'city' => $cityName,
            'street' => $address['street'],
            'note' => $address['note'] ?? null,
            'price' => $subTotal,
            'shipping_price' => $shippingPrice,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'coupon' => $cart->coupon,
            'tax_amount' => $address['tax_amount'] ?? 0,
            'shipping_company' => $address['shipping_company'] ?? null,
            'shipping_company_phone' => $address['shipping_company_phone'] ?? null,
        ]);

        $this->storeOrderItemsFromCart($order, $cart);

        return $order;
    }

    private function getLocationName(string $modelClass, int $id): ?string
    {
        return $modelClass::find($id)?->name;
    }

    private function getUserCart(): ?Cart
    {
        return Cart::with('items.product')
            ->where('user_id', auth('web')->user()->id)
            ->first();
    }

    private function storeOrderItemsFromCart(Order $order, Cart $cart): void
    {
        foreach ($cart->items as $item) {
            $order->orderItems()->create([
                'order_id' => $order->order_id,
                'product_id' => $item->product_id,
                'product_name' => optional($item->product)->name ?? 'Unknown Product',
                'product_desc' => optional($item->product)->small_desc ?? '',
                'product_quantity' => $item->quantity,
                'product_price' => $item->price,
                'data' => json_encode($item->attributes),
            ]);
        }
    }

    public function clearUserCart(Cart $cart): void
    {
        $cart->items()->delete();
        $cart->update(['coupon' => null]);
    }

    public function deductQuantitiesAfterPayment(Order $order): void
    {
        $order->load(['orderItems.product.variants']);

        foreach ($order->orderItems as $item) {
            $product = $item->product;

            if (!$product) {
                continue;
            }

            if ($product->variants->isNotEmpty()) {
                foreach ($product->variants as $variant) {
                    if ($variant->product_id === $product->id) {
                        $variant->decrement('stock', $item->product_quantity);
                    }
                }
            } else {
                $product->decrement('quantity', $item->product_quantity);
            }
        }
    }

    public function linkUserWithCouponIfUsed(Order $order): void
    {
        if (!$order->coupon) {
            return;
        }

        $coupon = Coupon::where('code_coupon', $order->coupon)->first();

        if ($coupon) {
            $alreadyLinked = DB::table('coupon_user')->where('user_id', $order->user_id)->where('coupon_id', $coupon->id)->exists();

            $alreadyIncremented = DB::table('orders')->where('order_id', $order->order_id)->where('coupon', $coupon->code_coupon)->exists();

            if (!$alreadyLinked && !$alreadyIncremented && $order->coupon === $coupon->code_coupon) {
                DB::table('coupon_user')->insert([
                    'user_id' => $order->user_id,
                    'coupon_id' => $coupon->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $coupon->increment('time_used');
            }
        }
    }

    public function generateInvoice($order): void
    {
        $order->load(['orderItems.product', 'orderItems.variant', 'user']);

        $locale = app()->getLocale();
        $view = $locale === 'ar' ? 'dashboard.orders.invoice-ar' : 'dashboard.orders.invoice';

        $fileName = 'invoice-' . str_replace('--', '-', $order->order_id) . '.pdf';
        $savePath = public_path('uploads/invoices/');
        $fullPath = $savePath . $fileName;

        if (!is_dir($savePath)) {
            mkdir($savePath, 0777, true);
        }

        $pdf = Pdf::loadView($view, compact('order'))->setPaper('a4', 'portrait');

        if ($locale === 'ar') {
            $pdf->setOption('isHtml5ParserEnabled', true);
            $pdf->setOption('isRemoteEnabled', true);
        }

        $pdf->save($fullPath);
    }
}
