@extends('layouts.website.app')

@section('meta_title', $global_seo['shop']?->getTranslation('meta_title', app()->getLocale()) ?? 'Home')
@section('meta_description', $global_seo['shop']?->getTranslation('meta_description', app()->getLocale()) ?? 'Home Page Description')
@section('meta_keywords', $global_seo['shop']?->getTranslation('meta_keywords', app()->getLocale()) ?? 'home, shop, ecommerce')

@section('content')

<section class="product product-sidebar footer-padding">
    <div class="container">
        @livewire('website.shop')
    </div>
</section>

@endsection



@push('js')
<script>
document.addEventListener('livewire:load', initPriceSlider);
document.addEventListener('livewire:navigated', initPriceSlider);

function initPriceSlider() {
  const slider = document.getElementById('price-slider');
  if (!slider) return;

  // منع الإنشاء المتكرر
  if (slider.noUiSlider) slider.noUiSlider.destroy();

  const startMin = parseInt(slider.dataset.min || '0', 10);
  const startMax = parseInt(slider.dataset.max || '10000', 10);

  noUiSlider.create(slider, {
    start: [startMin, startMax],
    connect: true,
    step: 50,
    range: { min: 0, max: 10000 },
    direction: document.documentElement.lang?.startsWith('ar') ? 'rtl' : 'ltr',


  });

  const minEl = document.getElementById('min-price');
  const maxEl = document.getElementById('max-price');

  // امسك كومبوننت Livewire الحالي
  const root = slider.closest('[wire\\:id]');
  const component = root ? Livewire.find(root.getAttribute('wire:id')) : null;

  slider.noUiSlider.on('update', (values) => {
    const min = Math.round(values[0]);
    const max = Math.round(values[1]);

    // عرض القيم مترجمة
    const isAr = document.documentElement.lang?.startsWith('ar');
    const cur  = isAr ? ' {{ __('website.currency') }}' : ' {{ __('website.currency') }}';
    minEl.textContent = (isAr ? `${min}${cur}` : `${min}${cur}`);
    maxEl.textContent = (isAr ? `${max}${cur}` : `${max}${cur}`);

    // تحديث قيم الفلترة في Livewire
    if (component) component.call('setPriceRange', min, max);
  });
}
</script>


@endpush





