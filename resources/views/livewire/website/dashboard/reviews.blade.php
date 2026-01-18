<div>
@if ($screen == 'reviews')
<div class="tab-pane fade @if($screen=='reviews') active show @endif">
<div class="top-selling-section">
<div class="row g-4">

@if ($orderItems->count() > 0)
@foreach ($orderItems as $item)
<div class="col-12">
<div class="review-card">

<div class="review-img">
    <img src="{{ asset('uploads/products/' . $item->product->images->first()->file_name) }}">
</div>

<div class="review-info">

    <a href="{{ route('website.products.show', $item->product->slug) }}" class="review-title">
        {{ $item->product->name }}
    </a>

    @if ($item->review)
        <div class="review-date">
            {{ $item->review->created_at->diffForHumans() }}
        </div>

        <div class="review-stars">
            @for ($i = 1; $i <= 5; $i++)
                <i class="fa fa-star" style="color: {{ $i <= $item->review->rating ? '#FFA800' : '#ccc' }}"></i>
            @endfor
        </div>

        <p class="review-comment">{{ $item->review->comment }}</p>

    @else
        <p class="no-review-text">{{ __('profile.no_review_yet') }}</p>
    @endif

</div>

<div class="review-actions">

    @if ($item->review)

        <a href="javascript:void(0)" wire:click="showReview({{ $item->review->id }})" class="review-btn">
            {{ __('profile.show_review') }}
        </a>

        <a href="{{ route('website.products.show', $item->product->slug) }}" class="review-btn">
            {{ __('profile.edit_review') }}
        </a>

    @else

        <a href="{{ route('website.products.show', $item->product->slug) }}" class="review-btn">
            {{ __('profile.add_first_review') }}
        </a>

    @endif

</div>

</div>
</div>
@endforeach
@else

<section class="blog about-blog footer-padding">
<div class="container">
<div class="blog-item">
    <div class="cart-img">
        <img src="{{ asset('assets/website/assets/images/homepage-one/empty-wishlist.webp') }}">
    </div>
    <div class="cart-content">
        <p class="content-title">{{ __('profile.no_purchased_products') }}</p>
        <a href="{{ route('website.shop') }}" class="shop-btn">{{ __('website.back_to_shop') }}</a>
    </div>
</div>
</div>
</section>

@endif

</div>
</div>
</div>
@endif


@if ($showModal)
<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
    <h5 class="modal-title">{{ __('profile.review_details') }}</h5>
    <button type="button" class="btn-close" wire:click="$set('showModal', false)"></button>
</div>

<div class="modal-body">

    <p><strong>{{ __('profile.rating') }}:</strong></p>

    <div class="review-stars mb-3">
        @for ($i = 1; $i <= 5; $i++)
            <i class="fa fa-star" style="color: {{ $i <= $selectedReview->rating ? '#FFA800' : '#ccc' }}"></i>
        @endfor
    </div>

    <p><strong>{{ __('profile.comment') }}:</strong></p>
    <p>{{ $selectedReview->comment }}</p>

</div>

<div class="modal-footer">
    <button class="btn btn-secondary" wire:click="$set('showModal', false)">
        {{ __('profile.close') }}
    </button>
</div>

</div>
</div>
</div>
@endif
</div>
