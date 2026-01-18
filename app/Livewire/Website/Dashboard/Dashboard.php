<?php

namespace App\Livewire\Website\Dashboard;

use Livewire\Component;
use Livewire\Attributes\On;

class Dashboard extends Component
{
    public $screen = 'dashboard';

    public $auth_user;
    public $new_orders_count;
    public $delivered_orders_count;

    public $total_orders;
    public $total_spent;
    public $tickets_count;
    public $wishlist_count;

    public function mount(
        $auth_user,
        $new_orders_count,
        $delivered_orders_count,
        $total_orders,
        $total_spent,
        $tickets_count,
        $wishlist_count
    ) {
        $this->auth_user = $auth_user;
        $this->new_orders_count = $new_orders_count;
        $this->delivered_orders_count = $delivered_orders_count;

        $this->total_orders = $total_orders;
        $this->total_spent = $total_spent;
        $this->tickets_count = $tickets_count;
        $this->wishlist_count = $wishlist_count;

         if (request()->has('screen')) {
        $this->screen = request('screen');
    }
    }

    #[On('dashboardSelectScreen')]
    public function selectScreen($screen)
    {
        $this->screen = $screen;
    }

    public function render()
    {
        return view('livewire.website.dashboard.dashboard');
    }
}
