<div>
    <div class="checkout-wrapper">
        <div class="account-section billing-section">
            <h5 class="wrapper-heading">{{ __('website.order_summary') }}</h5>
            <div class="order-summery">

                {{-- جدول المنتجات --}}
                <div class="subtotal product-total">
                    <h5 class="wrapper-heading">{{ __('website.product') }}</h5>
                    <h5 class="wrapper-heading">{{ __('website.quantity') }}</h5>
                    <h5 class="wrapper-heading">{{ __('website.total') }}</h5>
                </div>
                <hr>

                <div class="subtotal product-total">
                    <ul class="product-list">
                        @foreach ($cart->items as $item)
                            <li>
                                <div class="product-info">
                                    <h5 class="wrapper-heading">{{ Str::limit($item->product->name, 30
                                    , '...') }}</h5>

                                    <p class="paragraph">
                                        @if ($item->product_variant_id)
                                            @foreach ($item->attributes as $key => $attr)
                                                {{ $key . ' : ' . $attr }},
                                            @endforeach
                                        @else
                                            <span class="paragraph">{{ __('website.no_variables') }}</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="price">
                                    <h5 class="wrapper-heading">{{ $item->quantity }}</h5>
                                </div>
                                <div class="price">
                                    <h5 class="wrapper-heading">{{ $item->price * $item->quantity }}
                                        {{ __('website.currency') }}</h5>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <hr>

                {{-- Subtotal --}}
                <div class="subtotal product-total">
                    <h5 class="wrapper-heading">{{ __('website.subtotal') }}</h5>
                    <h5 class="wrapper-heading">
                        {{ $cart->items->sum(fn($item) => $item->price * $item->quantity) }}
                        {{ __('website.currency') }}
                    </h5>
                </div>

                {{-- Tax --}}
                @if ($taxAmount > 0)
                    <div class="subtotal product-total">
                        <h5 class="wrapper-heading">
                            {{ __('website.tax') }} ({{ $taxPercentage }}%)
                        </h5>
                        <h5 class="wrapper-heading">
                            +{{ number_format($taxAmount, 2) }} {{ __('website.currency') }}
                        </h5>
                    </div>
                @endif


                {{-- ✅ عرض شركات الشحن في حالة الشحن الخارجي --}}
                {{-- ✅ عرض شركات الشحن الخارجية --}}
                @if ($isExternal && !empty($shippingCompanies))
                    <div class="shipping-options mt-3">
                        <h5 class="fw-bold mb-3">{{ __('website.select_shipping_company') }}</h5>

                        <div class="row">
                            @foreach ($shippingCompanies as $index => $company)
                                <div class="col-12 mb-3">
                                    <div class="d-flex align-items-center justify-content-between p-3 border rounded shadow-sm"
                                        style="cursor:pointer; transition: all 0.2s ease;"
                                        wire:click="selectCompany({{ $index }})"
                                        @if (($selectedCompanyId ?? null) === ($company['id'] ?? null)) style="border:2px solid #ae1c9a; background-color:#faf5fc;" @endif>

                                        {{-- اللوجو --}}
                                        <div class="d-flex align-items-center gap-3">
                                            @if (!empty($company['logo']))
                                                <img src="{{ $company['logo'] }}"
                                                    alt="{{ $company['name'] ?? 'carrier' }}" width="50"
                                                    height="50" class="rounded border me-2">
                                            @endif
                                            <div>
                                                <h6 class="mb-1 fw-semibold text-capitalize">
                                                    {{ $company['name'] ?? '-' }}</h6>
                                                <small class="text-muted">
                                                    {{ $company['deliveryTime'] ?? __('website.default_delivery_time') }}
                                                </small>
                                            </div>
                                        </div>

                                        {{-- السعر واختيار الشركة --}}
                                        <div class="text-end">
                                            <input type="radio" name="shipping_company"
                                                value="{{ $company['id'] ?? '' }}" @checked(($selectedCompanyId ?? null) === ($company['id'] ?? null))
                                                class="form-check-input me-2" style="cursor:pointer;">
                                            <strong class="text-dark">{{ $company['price'] ?? 0 }}
                                                {{ __('website.currency') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- الشحن الداخلي أو الافتراضي --}}
                    <div class="subtotal product-total">
                        <ul class="product-list">
                            <li>
                                <div class="product-info">
                                    <p class="paragraph">{{ __('website.shipping') }}</p>
                                </div>
                                <div class="price">
                                    <h5 class="wrapper-heading">+{{ $shippingPrice }} {{ __('website.currency') }}
                                    </h5>
                                </div>
                            </li>
                        </ul>
                    </div>
                @endif


                <hr>

                {{-- المجموع النهائي --}}
                <div class="subtotal total">
                    <h5 class="wrapper-heading">{{ __('website.total') }}</h5>
                    <h5 class="wrapper-heading price">
                        {{ number_format($total, 2) }} {{ __('website.currency') }}
                    </h5>
                </div>
            </div>
        </div>
    </div>
</div>
