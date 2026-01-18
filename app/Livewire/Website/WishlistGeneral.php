<?php

namespace App\Livewire\Website;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Services\Website\GeneralWhishlist;

class WishlistGeneral extends Component
{
    protected GeneralWhishlist $wishlistService;

    protected $listeners = ['toggleWishlist' => 'toggleWishlist'];

    public function boot(GeneralWhishlist $wishlistService)
    {
        $this->wishlistService = $wishlistService;
    }

    public function toggleWishlist($productId)
    {
        if (!Auth::check()) {
            return redirect()->route('website.login.get');
        }

        $userId = Auth::id();

        $exists = \App\Models\Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            $this->wishlistService->remove($userId, $productId);
            $this->dispatch('wishlistToggled', ['productId' => $productId, 'inWishlist' => false]);
            $this->dispatch('wishlistAlert', ['message' => 'website.product_removed_from_wishlist']);
        } else {
            $this->wishlistService->add($userId, $productId);
            $this->dispatch('wishlistToggled', ['productId' => $productId, 'inWishlist' => true]);
            $this->dispatch('wishlistAlert', ['message' => 'website.product_added_to_wishlist']);
        }

        $this->dispatch('wishlistCountRefresh');
    }

    public function render()
    {
        return view('livewire.website.wishlist-general');
    }
}
