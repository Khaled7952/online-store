<?php

namespace App\Livewire\Website;

use Livewire\Component;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class ProductDetails extends Component
{
    public $product;
    public $variants;
    public $variantId = null;
    public $price;
    public $cartQuantity = 1;
    public $availableQuantity;
    public $selectedAttributes = [];
    public $cartAttributesArray = [];

    public function mount($product)
    {
        $this->product = $product;
        $this->variants = $product->variants;

        if ($product->isSimple()) {
            $this->price = $product->has_discount
                ? $product->getPriceAfterDiscount()
                : $product->price;

            $this->availableQuantity = $this->getAvailableStock();
        } else {
            $firstVariant = $product->variants->first();
            if ($firstVariant) {
                $this->variantId = $firstVariant->id;
                $this->price = $firstVariant->discount_price ?? $firstVariant->price;
                $this->availableQuantity = $this->getAvailableStock($firstVariant->id);

                foreach ($firstVariant->VariantAttributes as $attr) {
                    $this->selectedAttributes[$attr->attributeValue->attribute->name] =
                        $attr->attributeValue->value;
                }
            }
        }
    }

//   private function getAvailableStock($variantId = null)
// {
//     $key = $variantId
//         ? "stock:variant:{$variantId}"
//         : "stock:product:{$this->product->id}";

//     // 🔹 جلب الكمية من الكاش لو موجودة
//     $cached = Redis::get($key);
//     if ($cached !== null) {
//         return (int) $cached;
//     }

//     // 🔹 جلب الكمية من قاعدة البيانات
//     $productQty = $variantId
//         ? (int) (ProductVariant::find($variantId)?->stock ?? 0)
//         : (int) $this->product->quantity;

//     // 🔹 لو المنتج لا يدير المخزون
//     if ($this->product->manage_stock == 0) {
//         $productQty = 9999;
//     } elseif (auth('web')->check()) {
//         // 🔹 خصم الكمية اللي في الكارت للمستخدم الحالي
//         $userId = auth('web')->id();
//         $cartQty = CartItem::whereHas('cart', fn($q) => $q->where('user_id', $userId))
//             ->where('product_id', $this->product->id)
//             ->when($variantId, fn($q) => $q->where('product_variant_id', $variantId))
//             ->sum('quantity');

//         $productQty = max(0, $productQty - $cartQty);
//     }

//     // 🔹 تخزين الكمية في الكاش لمدة 5 أيام (لتتزامن مع الكارت)
//     Redis::setex($key, 60 * 60 * 24 * 5, $productQty);

//     return $productQty;
// }

private function getAvailableStock($variantId = null)
{
    $key = $variantId
        ? "stock:variant:{$variantId}"
        : "stock:product:{$this->product->id}";

    // ⭐ كمية الداتا بيز الأصلية
    $dbQuantity = $variantId
        ? (int)(ProductVariant::find($variantId)?->stock ?? 0)
        : (int)$this->product->quantity;

    // ⭐ لو المنتج لا يدير المخزون
    if ($this->product->manage_stock == 0) {
        return 9999;
    }

    // ⭐ كمية الكارت الحالية للمستخدم
    $userQtyInCart = 0;
    if (auth('web')->check()) {
        $userId = auth('web')->id();
        $userQtyInCart = CartItem::whereHas('cart', fn($q) => $q->where('user_id', $userId))
            ->where('product_id', $this->product->id)
            ->when($variantId, fn($q) => $q->where('product_variant_id', $variantId))
            ->sum('quantity');
    }

    // ⭐ المتبقي الحقيقي
    $available = max(0, $dbQuantity - $userQtyInCart);

    // ⭐ خزّن في الكاش
    Redis::setex($key, 60 * 60 * 24 * 5, $available);

    return $available;
}


    public function selectAttribute($attributeName, $value)
    {
        $this->selectedAttributes[$attributeName] = $value;

        $totalAttributes = $this->variants
            ->flatMap(fn($v) => $v->VariantAttributes->pluck('attributeValue.attribute.name'))
            ->unique()
            ->count();

        if (count($this->selectedAttributes) < $totalAttributes) {
            return;
        }

        $matchedVariant = $this->variants->first(function ($variant) {
            foreach ($this->selectedAttributes as $attrName => $attrValue) {
                if (
                    !$variant->VariantAttributes->contains(fn($va) =>
                        $va->attributeValue->attribute->name === $attrName &&
                        $va->attributeValue->value === $attrValue)
                ) {
                    return false;
                }
            }
            return true;
        });

        if ($matchedVariant) {
            $this->variantId = $matchedVariant->id;
            $this->price = $matchedVariant->discount_price ?? $matchedVariant->price;
            $this->availableQuantity = $this->getAvailableStock($matchedVariant->id);
            $this->cartQuantity = 1;
        }
    }

    public function incrementCartQuantity()
    {
        if ($this->product->manage_stock == 0) {
            $this->cartQuantity++;
            return;
        }

        if ($this->cartQuantity < $this->availableQuantity) {
            $this->cartQuantity++;
        }
    }

    public function decrementCartQuantity()
    {
        if ($this->cartQuantity > 1) {
            $this->cartQuantity--;
        }
    }

    public function addToCart()
    {
        $variantId = $this->variantId;
        $user = Auth::user();

        if ($this->product->manage_stock == 1 && $this->availableQuantity <= 0) {
            $this->dispatch('errorMessage', 'المنتج غير متاح حالياً.');
            return;
        }

        $finalPrice = $variantId
            ? (ProductVariant::find($variantId)?->discount_price ?? ProductVariant::find($variantId)?->price)
            : ($this->product->has_discount ? $this->product->getPriceAfterDiscount() : $this->product->price);

        $attributes = null;
        if ($variantId) {
            $variant = ProductVariant::with('VariantAttributes.attributeValue.attribute')->find($variantId);
            if ($variant) {
                $this->cartAttributesArray = [];
                foreach ($variant->VariantAttributes as $attr) {
                    $this->cartAttributesArray[$attr->attributeValue->attribute->name] =
                        $attr->attributeValue->value;
                }
                $attributes = json_encode($this->cartAttributesArray, JSON_UNESCAPED_UNICODE);
            }
        }

        if ($user) {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $this->product->id)
                ->when($variantId, fn($q) => $q->where('product_variant_id', $variantId))
                ->first();

            if ($cartItem) {
                $cartItem->increment('quantity', $this->cartQuantity);
            } else {
                $cart->items()->create([
                    'product_id' => $this->product->id,
                    'product_variant_id' => $variantId,
                    'price' => $finalPrice,
                    'quantity' => $this->cartQuantity,
                    'attributes' => $attributes,
                ]);
            }

            $this->syncToRedis($user->id, $this->product->id, $variantId, $finalPrice, $this->cartQuantity, $attributes);
        } else {
            $cartToken = $this->getCartToken();
            $redisKey = 'cart:' . $cartToken;

            $cart = Redis::get($redisKey);
            $cart = $cart ? json_decode($cart, true) : [];

            $key = $variantId ? "{$this->product->id}_{$variantId}" : "{$this->product->id}";
            $image = $this->product->images()->first()?->file_name ?? 'no-image.png';

            if (isset($cart[$key])) {
                $cart[$key]['quantity'] += $this->cartQuantity;
            } else {
                $cart[$key] = [
                    'product_id' => $this->product->id,
                    'variant_id' => $variantId,
                    'quantity' => $this->cartQuantity,
                    'price' => $finalPrice,
                    'name' => $this->product->name,
                    'img' => $image,
                    'attributes' => $this->cartAttributesArray ?? null,
                ];
            }

            Redis::setex($redisKey, 60 * 60 * 24 * 5, json_encode($cart));
        }

        $this->updateStockCacheAfterAdd($variantId, $this->cartQuantity);
        $this->availableQuantity = $this->getAvailableStock($variantId);
        $this->dispatch('successMessage', __('website.product_added_to_cart'));
        $this->dispatch('refreshCartIcon');
        $this->cartQuantity = 1;
    }

    private function getCartToken(): string
    {
        if (isset($_COOKIE['cart_token'])) return $_COOKIE['cart_token'];
        $token = bin2hex(random_bytes(16));
        setcookie('cart_token', $token, time() + (60 * 60 * 24 * 5), '/');
        return $token;
    }

    private function syncToRedis($userId, $productId, $variantId, $price, $qty, $attributes)
    {
        $key = "cart:user:{$userId}";
        $cart = Redis::get($key);
        $cart = $cart ? json_decode($cart, true) : [];

        $itemKey = $variantId ? "{$productId}_{$variantId}" : "{$productId}";

        if (isset($cart[$itemKey])) {
            $cart[$itemKey]['quantity'] += $qty;
        } else {
            $cart[$itemKey] = [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'quantity' => $qty,
                'price' => $price,
                'attributes' => $attributes,
            ];
        }

        Redis::setex($key, 60 * 60 * 24 * 5, json_encode($cart));
    }

    private function updateStockCacheAfterAdd($variantId = null, $addedQty = 1)
    {
        $key = $variantId ? "stock:variant:{$variantId}" : "stock:product:{$this->product->id}";
        $current = Redis::get($key);
        if ($current !== null) {
            $new = max(0, (int)$current - $addedQty);
            Redis::setex($key, 60 * 60 * 24 * 5, $new);
        }
    }

    public function render()
    {
        return view('livewire.website.product-details', [
            'variants' => $this->variants,
        ]);
    }
}
