<?php

namespace App\Livewire\Website\Cart;

use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class CartIcon extends Component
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

    private function restoreStockInRedis($productId, $variantId = null, $qty = 1)
    {
        $key = $variantId ? "stock:variant:{$variantId}" : "stock:product:{$productId}";
        $current = Redis::get($key);
        if ($current !== null) {
            $new = (int)$current + (int)$qty;
            Redis::setex($key, 60 * 60 * 24 * 5, $new);
        }
    }

    public function removeItemFromCart($id)
    {
        if (Auth::check()) {
            $cartItem = auth('web')->user()->cart->items()->where('id', $id)->first();

            if ($cartItem) {
                // ✅ رجّع الكمية قبل الحذف
                $this->restoreStockInRedis(
                    $cartItem->product_id,
                    $cartItem->product_variant_id,
                    $cartItem->quantity
                );

                $cartItem->delete();
            }

            if (auth('web')->user()->cart->items()->count() == 0) {
                auth('web')->user()->cart->update(['coupon' => null]);
            }
        } else {
            $redisKey = $this->getRedisKey();
            $json = Redis::get($redisKey);
            $cart = $json ? json_decode($json, true) : [];

            if (isset($cart[$id])) {
                // ✅ رجّع الكمية كمان للزائر
                $this->restoreStockInRedis(
                    $cart[$id]['product_id'] ?? null,
                    $cart[$id]['variant_id'] ?? null,
                    $cart[$id]['quantity'] ?? 1
                );

                unset($cart[$id]);
                Redis::setex($redisKey, 60 * 60 * 24 * 5, json_encode($cart));
            }
        }

        $this->dispatch('refreshCartIcon');
        $this->dispatch('orderSummaryRefresh');
    }

    #[On('refreshCartIcon')]
    public function render()
    {
        if (Auth::check()) {
            $cartItems = auth('web')->user()->cart->items ?? collect();

            $cartItems = $cartItems->map(function ($item) {
                $hasVariants = $item->product->variants()->exists();
                $item->display_name = $hasVariants ? 'منتج متنوع' : ($item->product->name ?? 'منتج');
                $item->final_price = $item->price ?? ($item->product->price ?? 0);
                $item->image = $item->product->images->first()->file_name ?? 'no-image.png';
                $item->key = $item->id; // نضيف key موحد للحذف
                return $item;
            });
        } else {
            $redisKey = $this->getRedisKey();
            $json = Redis::get($redisKey);

            // 👇 تفكيك آمن لأي شكل من الداتا
            $cart = $json ? json_decode($json, true) : [];
            if (is_string($cart)) $cart = json_decode($cart, true);

            $cartItems = collect($cart)->map(function ($item, $key) {
                if (is_object($item)) {
                    $item = json_decode(json_encode($item), true);
                }

                return (object) [
                    'key' => $key,
                    'quantity' => (int)($item['quantity'] ?? 1),
                    'display_name' => $item['name'] ?? $item['product_name'] ?? 'منتج',
                    'final_price' => (float)($item['price'] ?? 0),
                    'image' => $item['img'] ?? 'no-image.png',
                ];
            });
        }

        $cartItemsCount = $cartItems->count();

        return view('livewire.website.cart.cart-icon', [
            'cartItems' => $cartItems,
            'cartItemsCount' => $cartItemsCount,
        ]);
    }
}
