<div>
    <div class="tab-pane fade @if ($screen == 'tracking') active show @endif">

        <div class="tracking-container">

            {{-- Input + Button --}}
            <div class="track-input-box">
                <input type="text"
                       wire:model="track_order_id"
                       class="track-input"
                       placeholder="{{ __('profile.enter_order_id') }}">

                <button wire:click="loadOrder" class="track-btn">
                    {{ __('profile.track_now') }}
                </button>
            </div>

            {{-- Result --}}
            @if ($order)
                <div class="tracking-result">
                    <p class="tracking-title">
                        {{ __('profile.order_number') }}: {{ $order->order_id }}
                    </p>

                    <p class="tracking-message">
                        {{ $message }}
                    </p>
                </div>
            @endif

            {{-- Validation error --}}
            @error('track_order_id')
                <p class="tracking-error">{{ $message }}</p>
            @enderror

        </div>

    </div>
</div>
