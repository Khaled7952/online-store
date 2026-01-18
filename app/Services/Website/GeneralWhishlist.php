<?php

namespace App\Services\Website;

use App\Models\Wishlist;

class GeneralWhishlist
{

     public function add($userId, $productId)
    {
        return Wishlist::firstOrCreate([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);
    }

    public function remove($userId, $productId)
    {
        $wishlistProduct = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($wishlistProduct) {
            $wishlistProduct->delete();
            return true;
        }

        return false;
    }
}
