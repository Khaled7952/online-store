<div>
    {{-- ✅ رسالة عند تطبيق الكوبون --}}
    @if ($couponInfo != null)
        <div class="paragraph mt-2 d-flex justify-content-between align-items-center"
             style="color: green; font-weight: 500; border: 1px solid #28a745;
                    border-radius: 6px; padding: 8px 12px;">
            <span>{{ __('website.coupon_applied') }} <strong>{{ $couponCode }}</strong></span>
            <button wire:click="removeCoupon"
                    type="button"
                    style="border:none;background:transparent;color:red;
                           font-size:18px;font-weight:bold;cursor:pointer;line-height:1;">
                ×
            </button>
        </div>
    @endif

    {{-- ✅ حقل إدخال الكوبون بنفس الشكل الأصلي --}}
    @if ($cartItemsCount > 0)
        <div class="account-inner-form mt-3">
            <div class="review-form-name">
                <input
                    wire:model="code"
                    class="form-control"
                    placeholder="{{ __('website.enter_coupon') }}">
                <button
                    wire:click="applyCoupon"
                    type="button"
                    class="shop-btn">
                    {{ __('website.apply_coupon') }}
                </button>
            </div>
        </div>
    @endif
</div>

@script
<script>
$wire.on('couponApplied', (event) => {
    Swal.fire({
        position: "center",
        icon: "success",
        title: event,
        showConfirmButton: false,
        timer: 4000,
        background: "#ffffff",
    });
});

$wire.on('couponRemoved', (event) => {
    Swal.fire({
        position: "center",
        icon: "info",
        title: event,
        showConfirmButton: false,
        timer: 2500,
        background: "#ffffff",
    });
});

$wire.on('couponNotValid', (event) => {
    Swal.fire({
        position: "center",
        icon: "error",
        title: event,
        showConfirmButton: false,
        timer: 2500,
        background: "#ffffff",
    });
});
</script>
@endscript
