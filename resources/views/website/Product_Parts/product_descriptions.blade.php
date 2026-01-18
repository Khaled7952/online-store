@php
    $name = $item->name;
    $locale = app()->getLocale();

    if ($locale === 'ar') {
        $displayName = Str::limit($name, 70, '...');
    } else {
        $displayName = Str::limit($name, 70, '...');
    }
@endphp
<div class="product-description">
    <a href="{{ route('website.products.show', $item->slug) }}" class="product-details">
        {{ $displayName }}
    </a>
    <div class="price">
        @if ($item->has_variants && $item->variants->isNotEmpty())
            @php
                $minPrice = $item->variants->min(function ($variant) {
                    return $variant->discount_price && $variant->discount_price > 0
                        ? $variant->discount_price
                        : $variant->price;
                });
            @endphp

            <span class="new-price">
                {{ __('website.starts_from') }} {{ number_format($minPrice, 2) }} {{ __('website.currency') }}
            </span>
        @else
            @if ($item->has_discount == 0)
                <span class="new-price">{{ $item->price }}
                    {{ __('website.currency') }}</span>
            @else
                <span class="price-cut">{{ $item->price }}
                    {{ __('website.currency') }}</span>
                <span class="new-price">{{ $item->getPriceAfterDiscount() }}
                    {{ __('website.currency') }}</span>
            @endif
        @endif
    </div>
</div>
