<?php

namespace App\Livewire\Website\Checkout;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Setting;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Session;

class OrderSummary extends Component
{
    public $shippingPrice = 0;
    public $isExternal = false;
    public $shippingCompanies = [];
    public $selectedCompanyId = null;

    public function mount()
    {
        $saved = Session::get('shipping_company');

        if ($saved) {
            $this->isExternal = ($saved['type'] ?? 'internal') === 'external';
            $this->selectedCompanyId = $saved['id'] ?? null;
        }

        $this->shippingPrice = 0;
    }

    #[On('shippingPriceUpdated')]
    public function updateShippingPrice($price)
    {
        $this->shippingPrice = (float) $price;
    }

    #[On('shippingCompaniesUpdated')]
    public function setShippingCompanies(array $companies)
    {
        $this->shippingCompanies = $companies;
        $this->isExternal = true;

        if (!empty($companies)) {
            $this->selectCompany(0);
        } else {
            $this->isExternal = false;
            $this->shippingPrice = 0;
            $this->selectedCompanyId = null;
        }
    }

    public function selectCompany(int $index): void
    {
        if (!isset($this->shippingCompanies[$index])) return;

        $company = $this->shippingCompanies[$index];

        $this->selectedCompanyId = $company['id'] ?? null;
        $this->shippingPrice = (float) ($company['price'] ?? 0);

        Session::put('shipping_company', [
            'id' => $company['id'] ?? null,
            'name' => $company['name'] ?? '',
            'price' => $company['price'] ?? 0,
            'eta' => $company['deliveryTime'] ?? '',
            'logo' => $company['logo'] ?? '',
            'type' => 'external',
        ]);

        $this->dispatch('shippingPriceUpdated', price: $this->shippingPrice);
    }

    #[On('orderSummaryRefresh')]
    public function render()
    {
        $cart = Cart::with('items.product')->where('user_id', auth()->id())->first();

        // 🔥 الحساب الصحيح للـ subtotal
        $subtotal = $cart?->items->sum(fn($item) => $item->price * $item->quantity) ?? 0;

        // 🔥 الخصم
        $discount = 0;
        $couponData = Session::get('coupon');

        if ($couponData) {
            $coupon = Coupon::where('code_coupon', $couponData['code'])->first();

            if ($coupon && $coupon->couponIsValidForCart($subtotal)) {
                if ($coupon->discount_type === 'percent') {
                    $discount = ($subtotal * $coupon->discount_value) / 100;
                } else {
                    $discount = $coupon->discount_value;
                }
            }
        }

        // 🔥 الضريبة
        $settings = Setting::first();
        $taxPercentage = $settings->tax_percentage ?? 0;

        $taxAmount = ($subtotal - $discount) * ($taxPercentage / 100);

        // 🔥 المجموع النهائي
        $total = max(0, $subtotal - $discount + $this->shippingPrice + $taxAmount);

        // 🔥 القيمة النهائية للدفع — دي اللي تروح لـ Paymob
        $totalpayment = $total;

        // تخزين القيم
        session([
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping_price' => $this->shippingPrice,
            'final_totalpayment' => $totalpayment,
            'tax_amount' => $taxAmount,
            'tax_percentage' => $taxPercentage,
        ]);

        return view('livewire.website.checkout.order-summary', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'shippingPrice' => $this->shippingPrice,
            'isExternal' => $this->isExternal,
            'shippingCompanies' => $this->shippingCompanies,
            'selectedCompanyId' => $this->selectedCompanyId,
            'taxAmount' => $taxAmount,
            'taxPercentage' => $taxPercentage,
        ]);
    }
}
