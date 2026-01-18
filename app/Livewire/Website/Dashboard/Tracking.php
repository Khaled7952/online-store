<?php

namespace App\Livewire\Website\Dashboard;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Order;

class Tracking extends Component
{
    public $screen = 'dashboard';
    public $track_order_id;
    public $order;
    public $message;

    public function mount()
    {
        $this->screen = request()->get('tab', 'dashboard');
    }

    #[On('trackingSelectScreen')]
    public function selectScreen($screen)
    {
        $this->screen = $screen;
    }

    public function loadOrder()
    {
        $this->validate([
            'track_order_id' => 'required|string'
        ]);

        $this->order = Order::where('order_id', $this->track_order_id)
            ->where('user_id', auth()->id())
            ->first();

        if ($this->order) {
            $this->message = $this->getTrackingMessage();
        } else {
            $this->message = null;
            $this->addError('track_order_id', __('profile.order_not_found'));
        }
    }

    public function getTrackingMessage()
    {
        return match ($this->order->status) {

            'pending' => __('profile.tracking_pending'),

            'delivered' => $this->order->shipping_company
                ? __('profile.tracking_in_shipping_with_company', [
                    'company' => $this->order->shipping_company
                ])
                : __('profile.tracking_in_shipping'),

            'completed' => __('profile.tracking_delivered'),

            'cancelled' => __('profile.tracking_cancelled'),

            default => __('profile.tracking_unknown'),
        };
    }

    public function render()
    {
        return view('livewire.website.dashboard.tracking');
    }
}
