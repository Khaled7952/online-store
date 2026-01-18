<?php

namespace App\Livewire\Website\Cart;

use Livewire\Component;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Livewire\Attributes\On;

class CartTable extends Component
{
    private function getRedisKey()
    {
        if (Auth::check()) {
            return 'cart:' . Auth::id();
        }

        $cartToken = $_COOKIE['cart_token'] ?? null;

        if (!$cartToken) {
            $cartToken = bin2hex(random_bytes(16));
            setcookie('cart_token', $cartToken, time() + (60 * 60 * 24 * 5), '/');
        }

        return 'cart:' . $cartToken;
    }

    private function loadGuestCart()
    {
        $json = Redis::get($this->getRedisKey());
        $items = $json ? json_decode($json, true) : [];
        return collect($items);
    }

    // 🧹 إزالة عنصر من السلة
    public function removeItem($itemId)
    {
        if (Auth::check()) {
            $item = CartItem::find($itemId);

            if ($item) {
                // 🟢 رجع الكمية للمخزون
                $this->restoreStockInRedis($item->product_id, $item->product_variant_id, $item->quantity);

                $item->delete();
            }

            $cart = Auth::user()->cart;
            if ($cart && $cart->items()->count() == 0) {
                $cart->update(['coupon' => null]);
            }
        } else {
            $cart = Redis::get($this->getRedisKey());
            $cart = $cart ? json_decode($cart, true) : [];

            // المفتاح هنا بيكون "productId" أو "productId_variantId"
            foreach ($cart as $key => $product) {
                if (($product['product_id'] ?? null) == $itemId) {
                    $this->restoreStockInRedis(
                        $product['product_id'],
                        $product['variant_id'] ?? null,
                        $product['quantity'] ?? 1
                    );
                    unset($cart[$key]);
                    break;
                }
            }

            Redis::setex($this->getRedisKey(), 60 * 60 * 24 * 5, json_encode($cart));
        }

        $this->dispatch('refreshCartIcon');
        $this->dispatch('updateCart');
    }

    private function restoreStockInRedis($productId, $variantId = null, $qty = 1)
    {
        $key = $variantId ? "stock:variant:{$variantId}" : "stock:product:{$productId}";
        $current = Redis::get($key);
        if ($current !== null) {
            $new = (int)$current + (int)$qty;
            Redis::setex($key, 60 * 60 * 24 * 5, $new);
        }
    }

    // ➕ زيادة الكمية
    public function increaseQuantity($itemId)
{
    if (Auth::check()) {
        $item = CartItem::find($itemId);
        if ($item) {
            $key = $item->product_variant_id
                ? "stock:variant:{$item->product_variant_id}"
                : "stock:product:{$item->product_id}";

            $stock = (int)(Redis::get($key) ?? 0);

            // ✅ السماح بالزيادة فقط لو في مخزون
            if ($item->product->manage_stock == 0 || $stock > 0) {
                $item->increment('quantity');

                // 🔹 تقليل الكمية في الكاش
                if ($item->product->manage_stock == 1) {
                    Redis::setex($key, 60 * 60 * 24 * 5, max(0, $stock - 1));
                }
            }
        }
    } else {
        $items = $this->loadGuestCart()->map(function ($item) use ($itemId) {
            if (($item['product_id'] ?? null) == $itemId) {
                $key = isset($item['variant_id'])
                    ? "stock:variant:{$item['variant_id']}"
                    : "stock:product:{$item['product_id']}";

                $stock = (int)(Redis::get($key) ?? 0);

                if ($stock > 0) {
                    $item['quantity'] = ($item['quantity'] ?? 1) + 1;
                    Redis::setex($key, 60 * 60 * 24 * 5, max(0, $stock - 1));
                }
            }
            return $item;
        });
        Redis::set($this->getRedisKey(), json_encode($items->values()));
    }

    $this->dispatch('updateCart');
}


    // ➖ تقليل الكمية
    public function decreaseQuantity($itemId)
{
    if (Auth::check()) {
        $item = CartItem::find($itemId);

        if ($item && $item->quantity > 1) {
            // ✅ قلل الكمية في الكارت
            $item->decrement('quantity');

            // ✅ حدث المخزون في الكاش
            $key = $item->product_variant_id
                ? "stock:variant:{$item->product_variant_id}"
                : "stock:product:{$item->product_id}";

            $currentStock = (int)(Redis::get($key) ?? 0);
            Redis::setex($key, 60 * 60 * 24 * 5, $currentStock + 1);
        }
    } else {
        $items = $this->loadGuestCart()->map(function ($item) use ($itemId) {
            if (($item['product_id'] ?? null) == $itemId && ($item['quantity'] ?? 1) > 1) {
                $item['quantity'] -= 1;

                // ✅ تحديث المخزون في الكاش للزائر كمان
                $key = isset($item['variant_id'])
                    ? "stock:variant:{$item['variant_id']}"
                    : "stock:product:{$item['product_id']}";

                $currentStock = (int)(Redis::get($key) ?? 0);
                Redis::setex($key, 60 * 60 * 24 * 5, $currentStock + 1);
            }
            return $item;
        });

        Redis::set($this->getRedisKey(), json_encode($items->values()));
    }

    // 🔁 تحديث الواجهة فورًا
    $this->dispatch('updateCart');
}


    // 🗑️ تفريغ السلة بالكامل
    public function clearCart()
    {
        if (Auth::check()) {
            $cart = Auth::user()->cart;
            if ($cart) {
                foreach ($cart->items as $item) {
                    $this->restoreStockInRedis($item->product_id, $item->product_variant_id, $item->quantity);
                }
                $cart->items()->delete();
                $cart->update(['coupon' => null]);
            }
        } else {
            $cart = $this->loadGuestCart();
            foreach ($cart as $item) {
                $this->restoreStockInRedis($item['product_id'], $item['variant_id'] ?? null, $item['quantity'] ?? 1);
            }
            Redis::del($this->getRedisKey());
        }

        $this->dispatch('refreshCartIcon');
    }

    #[On('updateCart')]
    public function render()
    {
        if (Auth::check()) {
            $cart = Auth::user()->cart;
            if ($cart) {
                $cart->load('items.product.images');
                $cartItems = $cart->items;
            } else {
                $cartItems = collect();
            }
        } else {
            $cartItems = $this->loadGuestCart();
        }

        return view('livewire.website.cart.cart-table', [
            'cartItems' => $cartItems,
        ]);
    }
}
