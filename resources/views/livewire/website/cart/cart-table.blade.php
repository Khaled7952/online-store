<div>
    @if(!empty($cartItems) && count($cartItems) > 0)
    <div class="container">
        <div class="cart-section d-none d-md-block"><!-- ✅ desktop only -->
            <table>
                <tbody>
                    <tr class="table-row table-top-row">
                        <td class="table-wrapper wrapper-product">
                            <h5 class="table-heading">{{ __('website.products') }}</h5>
                        </td>
                        <td class="table-wrapper">
                            <div class="table-wrapper-center">
                                <h5 class="table-heading">{{ __('website.price') }}</h5>
                            </div>
                        </td>
                        <td class="table-wrapper">
                            <div class="table-wrapper-center">
                                <h5 class="table-heading">{{ __('website.quantity') }}</h5>
                            </div>
                        </td>
                        <td class="table-wrapper wrapper-total">
                            <div class="table-wrapper-center">
                                <h5 class="table-heading">{{ __('website.total') }}</h5>
                            </div>
                        </td>
                        <td class="table-wrapper wrapper-total">
                            <div class="table-wrapper-center">
                                <h5 class="table-heading">{{ __('website.attriutes') }}</h5>
                            </div>
                        </td>
                        <td class="table-wrapper">
                            <div class="table-wrapper-center">
                                <h5 class="table-heading">{{ __('website.action') }}</h5>
                            </div>
                        </td>
                    </tr>

                    @foreach ($cartItems as $item)
                        @php
                            $price = is_array($item) ? ($item['price'] ?? 0) : ($item->price ?? 0);
                            $qty = is_array($item) ? ($item['quantity'] ?? 1) : ($item->quantity ?? 1);
                            $total = $price * $qty;
                        @endphp
                        <tr class="table-row ticket-row">
                            <td class="table-wrapper wrapper-product">
                                <div class="wrapper">
                                    <div class="wrapper-img">
                                        <img src="{{ asset('uploads/products/' . (
                                            is_array($item)
                                                ? ($item['img'] ?? 'no-image.png')
                                                : optional($item->product->images->first())->file_name
                                        )) }}"
                                        alt="{{ is_array($item) ? ($item['name'] ?? '') : ($item->product->name ?? '') }}">
                                    </div>
                                    <div class="wrapper-content">
                                        <h5 class="heading">
                                            {{ is_array($item) ? ($item['name'] ?? '') : ($item->product->name ?? '') }}
                                        </h5>
                                    </div>
                                </div>
                            </td>

                            <td class="table-wrapper">
                                <div class="table-wrapper-center">
                                    <h5 class="heading">{{ $price }}</h5>
                                </div>
                            </td>

                            <td class="table-wrapper">
                                <div class="table-wrapper-center">
                                    <div class="quantity">
                                        <a href=""
                                            wire:click.prevent="decreaseQuantity({{ is_array($item) ? ($item['product_id'] ?? 0) : $item->id }})"
                                            class="minus">-</a>
                                        <span class="number">{{ $qty }}</span>
                                        <a href=""
                                            wire:click.prevent="increaseQuantity({{ is_array($item) ? ($item['product_id'] ?? 0) : $item->id }})"
                                            class="plus">+</a>
                                    </div>
                                </div>
                            </td>

                            <td class="table-wrapper wrapper-total">
                                <div class="table-wrapper-center">
                                    <h5 class="heading">{{ $total }}</h5>
                                </div>
                            </td>

                            <td class="table-wrapper">
                                <div class="table-wrapper-center">
                                    @php
                                        $attributes = is_array($item) ? ($item['attributes'] ?? null) : $item->attributes;
                                    @endphp

                                    @if(!empty($attributes))
                                        @foreach ($attributes as $attr => $value)
                                            <h5 style="margin-right: 4px" class="heading">{{ $attr . ':' . $value }}</h5>
                                        @endforeach
                                    @else
                                        <h5 class="heading">{{ __('website.no_attributes') }}</h5>
                                    @endif
                                </div>
                            </td>

                            <td class="table-wrapper">
                                <div class="table-wrapper-center">
                                    <a href="javascript:void(0)"
                                        wire:click="removeItem({{ is_array($item) ? ($item['product_id'] ?? 0) : $item->id }})">
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9.7 0.3C9.3 -0.1 8.7 -0.1 8.3 0.3L5 3.6L1.7 0.3C1.3 -0.1 0.7 -0.1 0.3 0.3C-0.1 0.7 -0.1 1.3 0.3 1.7L3.6 5L0.3 8.3C-0.1 8.7 -0.1 9.3 0.3 9.7C0.7 10.1 1.3 10.1 1.7 9.7L5 6.4L8.3 9.7C8.7 10.1 9.3 10.1 9.7 9.7C10.1 9.3 10.1 8.7 9.7 8.3L6.4 5L9.7 1.7C10.1 1.3 10.1 0.7 9.7 0.3Z"
                                                fill="#AAAAAA"></path>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- ✅ إجمالي السعر (Desktop) -->
            <div class="d-flex justify-content-{{ app()->getLocale() == 'ar' ? 'start' : 'start' }} mt-3">
                <h5 class="heading">
                    {{ __('website.total_price') }}:
                    <span class="fw-bold">
                        {{ $cartItems->sum(fn($i) => (is_array($i) ? ($i['price'] ?? 0) * ($i['quantity'] ?? 1) : ($i->price * $i->quantity))) }}
                        {{ __('website.currency') }}
                    </span>
                </h5>
            </div>

            <!-- ✅ أزرار التحكم (Desktop Only) -->
            <div class="wishlist-btn cart-btn d-none d-md-flex justify-content-end">
                <a href="" wire:click.prevent="clearCart" class="clean-btn">{{ __('website.clear_cart') }}</a>
                <button href="#" @click="$dispatch('updateCart')" class="shop-btn update-btn">
                    {{ __('website.update_cart') }}
                </button>
                <a href="{{ route('website.checkout.get') }}" class="shop-btn">
                    {{ __('website.proceced_to_checkout') }}
                </a>
            </div>
        </div>

        <!-- ✅ موبايل -->
        <div class="cart-mobile d-block d-md-none">
            @foreach ($cartItems as $item)
                <div class="cart-card mb-3">
                    <div class="cart-card-header">
                        <img src="{{ asset('uploads/products/' . (
                            is_array($item)
                                ? ($item['img'] ?? 'no-image.png')
                                : optional($item->product->images->first())->file_name
                        )) }}" alt="{{ is_array($item) ? ($item['name'] ?? '') : ($item->product->name ?? '') }}">
                        <div class="cart-info">
                            <h5>{{ is_array($item) ? ($item['name'] ?? '') : ($item->product->name ?? '') }}</h5>
                            <p class="price">{{ is_array($item) ? ($item['price'] ?? 0) : ($item->price ?? 0) }} {{ __('website.currency') }}</p>
                        </div>
                    </div>

                    <div class="cart-card-body">
                        <div class="qty-control">
                            <button wire:click.prevent="decreaseQuantity({{ is_array($item) ? ($item['product_id'] ?? 0) : $item->id }})">-</button>
                            <span>{{ is_array($item) ? ($item['quantity'] ?? 1) : ($item->quantity ?? 1) }}</span>
                            <button wire:click.prevent="increaseQuantity({{ is_array($item) ? ($item['product_id'] ?? 0) : $item->id }})">+</button>
                        </div>

                        <div class="total mt-2">
                            <span class="label">{{ __('website.total') }}:</span>
                            <span class="value">
                                {{ (is_array($item)
                                    ? (($item['price'] ?? 0) * ($item['quantity'] ?? 1))
                                    : ($item->price * $item->quantity))
                                }} {{ __('website.currency') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach

                        <!-- ✅ إجمالي السعر (Mobile) -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <h5 class="heading mb-0">{{ __('website.total_price') }}</h5>
                <h5 class="heading mb-0 fw-bold">
                    {{ $cartItems->sum(fn($i) => (is_array($i) ? ($i['price'] ?? 0) * ($i['quantity'] ?? 1) : ($i->price * $i->quantity))) }}
                    {{ __('website.currency') }}
                </h5>
            </div>

            <!-- ✅ أزرار التحكم (Mobile Only) -->
            <div class="wishlist-btn cart-btn d-flex flex-column align-items-center gap-2 mt-4">
                <a href="" wire:click.prevent="clearCart" class="clean-btn w-100 text-center">{{ __('website.clear_cart') }}</a>
                <button href="#" @click="$dispatch('updateCart')" class="shop-btn update-btn w-100">
                    {{ __('website.update_cart') }}
                </button>
                <a href="{{ route('website.checkout.get') }}" class="shop-btn w-100 text-center">
                    {{ __('website.proceced_to_checkout') }}
                </a>
            </div>


        </div>
    </div>
    @else
        <section class="blog about-blog footer-padding">
            <div class="container">
                <div class="blog-item" data-aos="fade-up"></div>
            </div>
        </section>
    @endif
</div>
