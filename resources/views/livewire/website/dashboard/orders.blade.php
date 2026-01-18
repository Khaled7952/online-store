<div>
     @if ($screen == 'orders')
    @foreach ($auth_user->orders as $order)
    <div class="tab-pane fade  @if ($screen == 'orders') active show @endif">

        <div class="order-card mb-4">

            <p><span class="order-number-label">{{ __('profile.order_number') }}:</span>
               <span class="order-number-value">{{ $order->order_id }}</span>
            </p>

            <p class="order-date">{{ $order->created_at }}</p>

            <p class="order-total">
              {{ number_format($order->total_price, 2) }} {{ __('website.currency') }}
            </p>

            <p class="order-status">{{ $order->status }}</p>

            <p class="order-address">  {{ $order->city }} , {{ $order->street }}</p>

            <div class="d-flex gap-2">

                <button wire:click="toggleOrderItems('{{ $order->order_id }}')" class="order-action-btn">
                    {{ __('profile.show_products') }}
                </button>

                <a href="{{ asset('uploads/invoices/invoice-'.$order->order_id.'.pdf') }}"
                   download class="order-action-btn">
                    {{ __('profile.download_invoice') }}
                </a>

            </div>

            @if ($expandedOrderId === $order->order_id)
                <div class="order-items-box mt-3">
                    @foreach ($order->orderItems as $item)
                        <div class="p-2 border-bottom">
                            <p class="fw-bold">{{ $item->product_name }}</p>
                            <p>{{ __('profile.quantity') }}: {{ $item->product_quantity }}</p>
                            <p>{{ __('profile.price') }}: {{ number_format($item->product_price, 2) }}</p>

                            @if ($item->attributes)
                                <p class="mt-1">
                                    @foreach ($item->attributes as $key => $value)
                                        <span class="badge bg-secondary">{{ $key }}: {{ $value }}</span>
                                    @endforeach
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
    @endforeach
    @endif
</div>
