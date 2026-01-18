<?php

namespace App\Services\Website;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Redis;

class CartSyncService
{

    public function syncRedisToDatabase(int $userId): void
{
    info('[CartSyncService] بدأ مزامنة بيانات الكارت للمستخدم: ' . $userId);

    // ✅ نحاول نقرأ cart_token من الكوكي
    $cartToken = $_COOKIE['cart_token'] ?? null;

    if (!$cartToken) {
        info('[CartSyncService] لا يوجد cart_token في الكوكي');
        return;
    }

    $redisKey = 'cart:' . $cartToken;
    $json = Redis::get($redisKey);

    if (!$json) {
        info('[CartSyncService] لا يوجد كارت في Redis بالمفتاح: ' . $redisKey);
        return;
    }

    $cartData = json_decode($json, true);
    if (empty($cartData)) {
        info('[CartSyncService] الكارت فارغ');
        return;
    }

    $cart = Cart::firstOrCreate(['user_id' => $userId]);
    info('[CartSyncService] تم جلب/إنشاء كارت ID: ' . $cart->id);

    foreach ($cartData as $key => $item) {
        if (!isset($item['product_id'])) {
            info('[CartSyncService] عنصر بدون product_id تم تخطيه');
            continue;
        }

        $productId = $item['product_id'];
        $variantId = $item['variant_id'] ?? null;
        $quantity  = max(1, (int)($item['quantity'] ?? 1));
        $price     = (float)($item['price'] ?? 0);

        info("[CartSyncService] معالجة: product={$productId} variant=" . ($variantId ?? 'null') . " qty={$quantity}");

        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->when($variantId, fn($q) => $q->where('product_variant_id', $variantId))
            ->first();

        if ($existing) {
            $existing->increment('quantity', $quantity);
            info("[CartSyncService] زيادة الكمية لمنتج {$productId}");
        } else {
            $attributes = null;
            if ($variantId) {
                $variant = ProductVariant::with('VariantAttributes.attributeValue.attribute')->find($variantId);
                if ($variant) {
                    $attrs = [];
                    foreach ($variant->VariantAttributes as $attr) {
                        $attrs[$attr->attributeValue->attribute->name] = $attr->attributeValue->value;
                    }
                    $attributes = json_encode($attrs, JSON_UNESCAPED_UNICODE);
                }
            }

            CartItem::create([
                'cart_id'            => $cart->id,
                'product_id'         => $productId,
                'product_variant_id' => $variantId,
                'price'              => $price,
                'quantity'           => $quantity,
                'attributes'         => $attributes,
            ]);

            info("[CartSyncService] إنشاء CartItem جديد لمنتج {$productId}");
        }
    }

    // ✅ نحذف الكارت من Redis بعد المزامنة
    Redis::del($redisKey);
    info('[CartSyncService] حذف المفتاح من Redis: ' . $redisKey);

    info('[CartSyncService] ✅ المزامنة تمت بنجاح');
}

}
