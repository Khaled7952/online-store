{{-- some categories section --}}
<section class="product-category mt-5 mb-5">
    <div class="container">
        <div class="section-title">
            <h5>{{ __('website.our_categories') }}</h5>
            <a href="{{ route('website.categories.index') }}" class="view">{{ __('website.view_all') }}</a>
        </div>

        {{-- <div class="category-section">
            @forelse ($someCategories as $item)
                <div class="product-wrapper category-card"
                    data-slug="{{ route('website.categories.products', $item->slug) }}"
                    data-aos="fade-right"
                    data-aos-duration="10"
                    style="cursor:pointer;">

                    <div class="wrapper-img">
                        <img src="{{ asset($item->icon) }}" alt="{{ $item->name }}">
                    </div>

                    <div class="wrapper-info">
                        <a href="{{ route('website.categories.products',$item->slug) }}"
                           class="wrapper-details">{{ $item->name }}</a>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">{{ __('website.no_categories') }}</div>
            @endforelse
        </div> --}}

        <div class="category-section">
            @forelse ($someCategories as $item)
                @php
                    $shopBase = route('website.shop', [], false) ?? url('/shop');
                    $query = http_build_query(['categoryIds' => [(int) $item->id]], '', '&', PHP_QUERY_RFC3986);
                    $shopUrl = $shopBase . '?' . $query;
                @endphp

                <div class="product-wrapper category-card position-relative" data-slug="{{ $shopUrl }}"
                    data-aos="fade-right" data-aos-duration="10" style="cursor:pointer;" role="link" tabindex="0"
                    onclick="location.href='{{ $shopUrl }}'"
                    onkeydown="if(event.key==='Enter' || event.key===' '){event.preventDefault();location.href='{{ $shopUrl }}'}">
                    {{-- الرابط الممدود يغطي الكارد كله --}}
                    <a href="{{ $shopUrl }}" class="stretched-link" aria-label="{{ $item->name }}"></a>

                    <div class="wrapper-img">
                        <img src="{{ asset($item->icon) }}" alt="{{ $item->name }}">
                    </div>

                    <div class="wrapper-info">
                        {{-- خليه span عشان مايبقاش فيه anchor جوه anchor --}}
                        <span class="wrapper-details">{{ $item->name }}</span>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">{{ __('website.no_categories') }}</div>
            @endforelse
        </div>


    </div>
</section>

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.category-card').forEach(function(card) {
                card.addEventListener('click', function(e) {
                    if (!e.target.closest('a')) {
                        window.location.href = this.dataset.slug;
                    }
                });
            });
        });
    </script>
@endpush
