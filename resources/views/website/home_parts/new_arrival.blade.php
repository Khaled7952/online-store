     {{--  new Arraivals section --}}
     @if ($homePageProducts['newArriavals']->count() > 0)
         <section class="product arrival">
             <div class="container">
                 <div class="section-title">
                     <h5>{{ __('website.new_arrivals') }} </h5>
                     <a href="{{ route('website.products.by.type', 'new-arrivals') }}"
                         class="view">{{ __('website.view_all') }}</a>
                 </div>
                 <div class="arrival-section">
                     <div class="row g-5">
                         @forelse($homePageProducts['newArriavals'] as $item)
                             <div class="col-lg-3 col-sm-6">
                                 <div class="product-wrapper" data-aos="fade-up">
                                     <div class="product-img">
                                         <img src="{{ asset('uploads/products/' . $item->images->first()->file_name) }}"
                                             alt="product-img">
                                         @if ($item->brand)
                                             <div
                                                 class="position-absolute top-0 start-0 bg-danger text-white py-1 px-2 m-2 rounded">
                                                 {{ $item->brand->name }}
                                             </div>
                                         @endif


                                         <div class="product-cart-items">
                                             @include('website.Product_Parts.cart_items', [
                                                 'item' => $item,
                                             ])

                                         </div>
                                     </div>
                                     <div class="product-info">
                                         @include('website.Product_Parts.ratings', [
                                             'rating' => $item->average_rating,
                                             'count' => $item->ratings_count,
                                         ])


                                         @include('website.Product_Parts.product_descriptions', [
                                             'item' => $item,
                                         ])
                                     </div>

                                     <div class="product-cart-btn">
                                         <a href="{{ route('website.products.show', $item->slug) }}"
                                             class="product-btn">
                                             {{ __('website.show_product') }}
                                         </a>
                                     </div>

                                 </div>
                             </div>
                         @empty

                         @endif
                     </div>
                 </div>
             </div>
         </section>
     @endif
