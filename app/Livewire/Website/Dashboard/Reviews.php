<?php

namespace App\Livewire\Website\Dashboard;

use App\Models\ProductPreview;
use Livewire\Component;
use Livewire\Attributes\On;

class Reviews extends Component
{
    public $screen = 'dashboard';
    public $auth_user;

    public $showModal = false;
    public $selectedReview;

    public function mount($auth_user)
    {
        $this->auth_user = $auth_user;
    }

    #[On('reviewSelectScreen')]
    public function selectScreen($screen)
    {
        $this->screen = $screen;
    }

    public function showReview($reviewId)
    {
        $this->selectedReview = ProductPreview::find($reviewId);
        $this->showModal = true;
    }

   public function render()
{
    $orderItems = $this->auth_user
        ->orders()
        ->with('orderItems.product.images')
        ->get()
        ->pluck('orderItems')
        ->flatten();

    $uniqueItems = $orderItems->unique('product_id')->values();

    $reviews = ProductPreview::where('user_id', $this->auth_user->id)->get();

    foreach ($uniqueItems as $item) {
        $item->review = $reviews->where('product_id', $item->product_id)->first();
    }

    return view('livewire.website.dashboard.reviews', [
        'orderItems' => $uniqueItems,
    ]);
}

}
