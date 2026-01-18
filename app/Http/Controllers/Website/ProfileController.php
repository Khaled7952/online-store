<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function showProfile()
    {
        $user = auth('web')->user();

        $new_orders_count = $user->orders()->where('status', 'pending')->count();
        $delivered_orders_count = $user->orders()->where('status', 'delivered')->count();

        $total_orders = $user->orders()->count();
        $total_spent = $user->orders()->sum('total_price');

        $tickets_count = 0;

        $wishlist_count = $user->wishlists()->count();

        $auth_user = $user->load(['country', 'governorate', 'city']);

        return view('website.profile.index', [
            'auth_user'             => $auth_user,
            'new_orders_count'      => $new_orders_count,
            'delivered_orders_count'=> $delivered_orders_count,
            'total_orders'          => $total_orders,
            'total_spent'           => $total_spent,
            'tickets_count'         => $tickets_count,
            'wishlist_count'        => $wishlist_count,
        ]);
    }
}
