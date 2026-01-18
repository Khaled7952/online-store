{{-- some Brands section --}}
<section class="product brand mt-5 mb-5" data-aos="fade-up">
    <div class="container">
        <div class="section-title">
            <h5>{{ __('website.brands_of_products') }}</h5>
            <a href="{{ route('website.brands.index') }}" class="view">{{ __('website.view_all') }}</a>
        </div>
        <div class="brand-section">
            @forelse ($someBrands as $item)
    @php
        // لينك صفحة الشوب مع فلترة البراند
        $shopBase = route('website.shop', [], false) ?? url('/shop');
        $query    = http_build_query(['brandIds' => [(int) $item->id]], '', '&', PHP_QUERY_RFC3986);
        $shopUrl  = $shopBase.'?'.$query;
    @endphp

    <div class="product-wrapper brand-card position-relative"
         data-url="{{ $shopUrl }}"
         style="cursor:pointer;"
         data-aos="fade-right"
         data-aos-duration="10"
         role="link" tabindex="0"
         onclick="location.href=this.dataset.url"
         onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();location.href=this.dataset.url}">

        {{-- يغطي الكارد بالكامل --}}
        <a href="{{ $shopUrl }}" class="stretched-link" aria-label="{{ $item->name }}"></a>

        <div class="wrapper-img">
            <img src="{{ asset($item->logo) }}" alt="{{ $item->name }}" width="75" height="auto">
        </div>

        {{-- لو حابب تُظهر الاسم تحت اللوجو:
        <div class="wrapper-info">
            <span class="wrapper-details">{{ $item->name }}</span>
        </div>
        --}}
    </div>
@empty
@endforelse

        </div>
    </div>
</section>

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.brand-card').forEach(function(card) {
            card.addEventListener('click', function(e) {
                if (!e.target.closest('a')) {
                    window.location.href = this.dataset.slug;
                }
            });
        });
    });
</script>
@endpush
