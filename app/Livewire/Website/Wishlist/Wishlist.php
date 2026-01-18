<?php

namespace App\Livewire\Website\Wishlist;

use Livewire\Component;
use App\Services\Website\GeneralWhishlist;

class Wishlist extends Component
{
    public $product;
    public $inWishlist = false;
    public $type = null;

    protected GeneralWhishlist $wishlistService;

    // 🔹 حقن السيرفس أول ما الكومبوننت يشتغل
    public function boot(GeneralWhishlist $wishlistService)
    {
        $this->wishlistService = $wishlistService;
    }

    public function mount($product, $type = null)
    {
        $this->type = $type;
        $this->product = $product;

        if (auth('web')->check()) {
            $this->inWishlist = \App\Models\Wishlist::where('product_id', $product->id)
                ->where('user_id', auth('web')->id())
                ->exists();
        }
    }

    // ✅ إضافة منتج إلى الويش ليست
    public function addToWishlist($productId)
    {
        if (!auth('web')->check()) {
            return redirect()->route('website.login.get');
        }

        $this->wishlistService->add(auth('web')->id(), $productId);
        $this->inWishlist = true;

        $this->dispatch('addToWishlist', __('website.product_added_to_wishlist'));
        $this->dispatch('wishlistCountRefresh');
    }

    // ❌ إزالة منتج من الويش ليست
    public function removeFromWishlist($productId)
    {
        if (!auth('web')->check()) {
            return redirect()->route('website.login.get');
        }

        $removed = $this->wishlistService->remove(auth('web')->id(), $productId);

        if ($removed) {
            $this->inWishlist = false;
            $this->dispatch('removeFromWishlist', __('website.product_removed_from_wishlist'));
            $this->dispatch('wishlistCountRefresh');
        }
    }

    public function render()
    {
        return view('livewire.website.wishlist.wishlist');
    }
}
