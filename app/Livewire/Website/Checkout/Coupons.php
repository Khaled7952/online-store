<?php

namespace App\Livewire\Website\Checkout;

use App\Models\Cart;
use App\Models\Coupon;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Coupons extends Component
{
    public $code;
    public $cart;
    public $cartItemsCount = 0;
    public $couponInfo = null;
    public $couponCode = null;

    public function mount()
    {
        $this->cart = Cart::where('user_id', Auth::id())->with('items')->first();
        $this->cartItemsCount = $this->cart?->items->count() ?? 0;

        // ✅ Check if there’s an existing coupon linked to the cart
        if ($this->cart && $this->cart->coupon) {
            $coupon = Coupon::where('code_coupon', $this->cart->coupon)->first();

            if ($coupon && $coupon->couponIsValid()) {
                $this->recalculateCartDiscount($this->cart, $coupon);
                $this->couponCode = $coupon->code_coupon;
                $this->couponInfo = __('website.coupon_applied');
            } else {
                $this->resetCartDiscount($this->cart);
            }
        }
    }

    public function applyCoupon()
    {
        $coupon = Coupon::where('code_coupon', $this->code)->first();

        if (!$coupon || !$coupon->couponIsValid()) {
            $this->dispatch('couponNotValid', __('website.coupon_invalid'));
            return;
        }

        $alreadyUsed = DB::table('coupon_user')->where('user_id', Auth::id())->where('coupon_id', $coupon->id)->exists();

        if ($alreadyUsed) {
            $this->dispatch('couponNotValid', __('website.coupon_already_used'));
            return;
        }

        $cart = Cart::where('user_id', Auth::id())->with('items')->first();
        $subtotal = $cart->items->sum(fn($item) => $item->price * $item->quantity);

        if ($coupon->min_cart_value && $subtotal < $coupon->min_cart_value) {
            $this->dispatch('couponNotValid', __('website.coupon_min_value'));
            return;
        }

        $this->recalculateCartDiscount($cart, $coupon);
        $cart->update(['coupon' => $coupon->code_coupon]);

        $this->couponCode = $coupon->code_coupon;
        $this->couponInfo = __('website.coupon_applied');

        $this->dispatch('couponApplied', $this->couponInfo);
        $this->dispatch('orderSummaryRefresh');
    }

    // ✅ Calculate discount dynamically based on quantity
    private function recalculateCartDiscount($cart, $coupon)
    {
        foreach ($cart->items as $item) {
            $originalPerUnit = $item->original_price ?? $item->price;
            $originalTotal = $originalPerUnit * $item->quantity;

            if ($coupon->discount_type === 'percentage') {
                $discountTotal = $originalTotal * ($coupon->discount_value / 100);
            } else {
                $discountTotal = $coupon->discount_value * $item->quantity;
            }

            $finalTotal = max(0, $originalTotal - $discountTotal);
            $finalPerUnit = $finalTotal / $item->quantity;
            $discountPerUnit = $originalPerUnit - $finalPerUnit;

            $item->update([
                'original_price' => $originalPerUnit,
                'discount_value' => $discountPerUnit,
                'discount_type' => $coupon->discount_type,
                'price' => $finalPerUnit,
            ]);
        }
    }

    // ✅ Reset coupon and restore original prices
    private function resetCartDiscount($cart)
    {
        foreach ($cart->items as $item) {
            if ($item->original_price) {
                $item->update([
                    'price' => $item->original_price,
                    'original_price' => null,
                    'discount_value' => null,
                    'discount_type' => null,
                ]);
            }
        }

        $cart->update(['coupon' => null]);
        $this->couponCode = null;
        $this->couponInfo = null;
    }

    // ✅ Manual coupon removal by user
    public function removeCoupon()
    {
        $cart = Cart::where('user_id', Auth::id())->with('items')->first();
        $this->resetCartDiscount($cart);

        $this->dispatch('orderSummaryRefresh');
        $this->dispatch('couponRemoved', __('website.coupon_removed'));
    }

    public function render()
    {
        return view('livewire.website.checkout.coupons');
    }
}
