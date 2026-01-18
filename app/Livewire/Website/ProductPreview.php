<?php

namespace App\Livewire\Website;

use Livewire\Component;
use App\Models\ProductPreview as ProductReviewModel;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class ProductPreview extends Component
{
    public $product;
    public $review;
    public $rating;
    public $canReview = false;
    public $existingReview = null;

    public function mount($product)
    {
        $this->product = $product->load('productPreviews');

        if (Auth::check()) {
            $userId = Auth::id();

            $this->canReview = OrderItem::where('product_id', $product->id)
                ->whereHas('order', fn($q) => $q->where('user_id', $userId))
                ->exists();

            $this->existingReview = ProductReviewModel::where('product_id', $product->id)
                ->where('user_id', $userId)
                ->first();

            if ($this->existingReview) {
                $this->review = $this->existingReview->comment;
                $this->rating = $this->existingReview->rating;
            }
        }
    }

    public function submitReview()
    {
        $this->validate([
            'review' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $userId  = Auth::id();
        $product = $this->product;

        ProductReviewModel::updateOrCreate(
            ['user_id' => $userId, 'product_id' => $product->id],
            ['comment' => $this->review, 'rating' => $this->rating]
        );

        $average = $product->productPreviews()->avg('rating');
        $count   = $product->productPreviews()->count();

        $product->update([
            'average_rating' => round($average, 2),
            'ratings_count'  => $count,
        ]);

        $this->product->refresh();
        $this->dispatch('reviewSubmitted', __('website.review_updated'));
    }

    public function deleteReview()
{
    $userId  = Auth::id();
    $product = $this->product;

    $review = ProductReviewModel::where('product_id', $product->id)
        ->where('user_id', $userId)
        ->first();

    if ($review) {
        $review->delete();

        $average = $product->productPreviews()->avg('rating');
        $count   = $product->productPreviews()->count();

        $product->update([
            'average_rating' => round($average ?? 0, 2),
            'ratings_count'  => $count,
        ]);

        $this->reset(['review', 'rating', 'existingReview']);
        $this->product->refresh();

        $this->dispatch('reviewDeleted', __('website.review_deleted'));
    }
}


    public function render()
    {
        return view('livewire.website.product-preview');
    }
}
