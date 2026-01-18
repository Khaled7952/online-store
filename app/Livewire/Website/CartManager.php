<?php

namespace App\Livewire\Website;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Cart;
use App\Models\CartItem;
use App\Services\Website\GeneralWhishlist;
use Livewire\Attributes\On;

class CartManager extends Component
{
    protected GeneralWhishlist $wishlistService;

    public $items = [];
    public $cartCount = 0;

    protected $listeners = ['addToCart' => 'addToCart'];

    public function boot(GeneralWhishlist $wishlistService)
    {
        $this->wishlistService = $wishlistService;
    }

    public function mount()
    {
        $this->loadCart();
    }

    // ✅ مفتاح الكارت الفريد (بدون سيشن)
    private function getCartToken(): string
    {
        if (isset($_COOKIE['cart_token'])) {
            return $_COOKIE['cart_token'];
        }

        $token = bin2hex(random_bytes(16));
        setcookie('cart_token', $token, time() + 60 * 60 * 24 * 5, '/'); // 5 أيام
        return $token;
    }

    private function getRedisKey()
    {
        return 'cart:' . $this->getCartToken();
    }

    private function loadCart()
    {
        $json = Redis::get($this->getRedisKey());
        $this->items = $json ? json_decode($json, true) : [];
        $this->cartCount = count($this->items);
    }

    #[On('addToCart')]
    public function addToCart($productId, $variantId = null, $qty = 1)
    {
        $variantId = $variantId ?: null;
        $product = Product::find($productId);

        if (!$product) {
            $this->dispatch('showAlert', ['message' => __('website.product_not_found')]);
            return;
        }

        // 🟣 لو المنتج عنده متغيرات → نمنع الإضافة من الكارت العام
        if ($product->has_variants) {
            $this->dispatch('showAlert', [
                'message' => __('website.please_select_variant_first'),
            ]);
            return;
        }

        // ✅ تحديد مفتاح المخزون في Redis
        $stockKey = $variantId ? "stock:variant:{$variantId}" : "stock:product:{$product->id}";

        // 🔹 قراءة المخزون من الكاش أو قاعدة البيانات
        $cachedStock = Redis::get($stockKey);
        if ($cachedStock === null) {
            $currentStock = $variantId ? (int) (ProductVariant::find($variantId)?->stock ?? 0) : (int) ($product->quantity ?? 0);

            if ($product->manage_stock == 0) {
                $currentStock = 9999;
            }

            Redis::setex($stockKey, 60 * 60 * 24 * 5, $currentStock);
        } else {
            $currentStock = (int) $cachedStock;
        }

        // ❌ تحقق من الكمية
        if ($product->manage_stock == 1 && $currentStock <= 0) {
            $this->dispatch('showAlert', [
                'message' => __('website.out_of_stock'),
            ]);
            return;
        }

        // 💰 السعر النهائي
        $price = $variantId ? ProductVariant::find($variantId)?->discount_price ?? ProductVariant::find($variantId)?->price : ($product->has_discount ? $product->getPriceAfterDiscount() : $product->price);

        // ✅ الإضافة فعلاً
        if (Auth::check()) {
            $userId = Auth::id();
            $cart = Cart::firstOrCreate(['user_id' => $userId]);

            $cartItem = CartItem::where('cart_id', $cart->id)->where('product_id', $productId)->when($variantId, fn($q) => $q->where('product_variant_id', $variantId))->first();

            if ($cartItem) {
                $cartItem->increment('quantity', $qty);
            } else {
                $cart->items()->create([
                    'product_id' => $productId,
                    'product_variant_id' => $variantId,
                    'price' => $price,
                    'quantity' => $qty,
                ]);
            }
        } else {
            $cart = $this->items;
            $key = $variantId ? "{$productId}_{$variantId}" : "{$productId}";
            $image = $product->images()->first()?->file_name ?? 'no-image.png';

            if (isset($cart[$key])) {
                $cart[$key]['quantity'] += $qty;
            } else {
                $cart[$key] = [
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'quantity' => $qty,
                    'price' => $price,
                    'name' => $product->name,
                    'img' => $image,
                ];
            }

            Redis::setex($this->getRedisKey(), 60 * 60 * 24 * 5, json_encode($cart));
            $this->items = $cart;
        }

        // ✅ تحديث المخزون في Redis بعد الإضافة
        if ($product->manage_stock == 1) {
            $newStock = max(0, $currentStock - $qty);
            Redis::setex($stockKey, 60 * 60 * 24 * 5, $newStock);
        }

        // ✅ تنبيه النجاح (هنا فقط)
        $this->dispatch('showAlert', ['message' => __('website.product_added_to_cart')]);
        $this->dispatch('refreshCartIcon');
    }

    // ❌ حذف عنصر
    public function removeItem($productId, $variantId = null)
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
            if ($cart) {
                $cart->items()->where('product_id', $productId)->when($variantId, fn($q) => $q->where('product_variant_id', $variantId))->delete();
            }
        } else {
            $cart = $this->items;
            $key = $variantId ? "{$productId}_{$variantId}" : "{$productId}";
            unset($cart[$key]);
            Redis::setex($this->getRedisKey(), 60 * 60 * 24 * 5, json_encode($cart));
            $this->items = $cart;
        }

        $this->dispatch('refreshCartIcon');
        $this->dispatch('showAlert', ['message' => __('website.product_removed_from_cart')]);
    }

    public function addToWishlist($productId)
    {
        if (!Auth::check()) {
            return redirect()->route('website.login.get');
        }

        $this->wishlistService->add(Auth::id(), $productId);

        $this->dispatch('showAlert', ['message' => __('website.product_added_to_wishlist')]);
        $this->dispatch('wishlistCountRefresh');
    }

    public function removeFromWishlist($productId)
    {
        if (!Auth::check()) {
            return redirect()->route('website.login.get');
        }

        $removed = $this->wishlistService->remove(Auth::id(), $productId);

        if ($removed) {
            $this->dispatch('showAlert', ['message' => __('website.product_removed_from_wishlist')]);
            $this->dispatch('wishlistCountRefresh');
        }
    }

    public function render()
    {
        return view('livewire.website.cart-manager');
    }
}
