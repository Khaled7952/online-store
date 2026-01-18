<div class="product-review-section mt-5">
    <h5 class="intro-heading mb-4">{{ __('website.reviews') }}</h5>

    <div class="review-wrapper">
        {{-- ✅ Review Box (for logged-in buyers only) --}}
        @if(Auth::check() && $canReview)
            <div class="review-box mb-4 p-4 border rounded shadow-sm bg-light">
                <label for="rating" class="mb-3 fw-semibold d-block" style="font-size: 16px;">
                    {{ $existingReview ? __('website.update_your_review') : __('website.your_rating') }}
                </label>

                {{-- ⭐ Rating Buttons (1–5) --}}
                <div class="rating-buttons mb-3 d-flex gap-3 flex-wrap">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button"
                                wire:click="$set('rating', {{ $i }})"
                                class="btn fw-bold rounded-circle"
                                style="
                                    width: 45px; height: 45px;
                                    background-color: {{ $rating == $i ? 'var(--primary-color)' : 'transparent' }};
                                    color: {{ $rating == $i ? '#fff' : 'var(--primary-color)' }};
                                    border: 2px solid var(--primary-color);
                                    font-size: 16px;
                                    transition: all 0.3s;
                                ">
                            {{ $i }}
                        </button>
                    @endfor
                </div>

                {{-- 💬 Review Text --}}
                <label for="review" class="mb-2 fw-semibold">{{ __('website.write_a_review') }}</label>
                <textarea wire:model="review"
                          id="review"
                          class="form-control border-2"
                          rows="3"
                          style="font-size: 15px;"
                          placeholder="{{ __('website.write_your_experience') }}"></textarea>

                @error('review')
                    <div class="text-danger mt-1 small">{{ $message }}</div>
                @enderror

                {{-- 🚀 Action Buttons --}}
                <div class="text-end mt-3 d-flex gap-3 flex-wrap">
                    {{-- ✅ Update or Submit Button --}}
                    <button wire:click="submitReview" type="button"
                            class="shop-btn px-5 py-2 fw-semibold"
                            style="font-size: 15px;">
                        {{ $existingReview ? __('website.update_review') : __('website.submit') }}
                    </button>

                    {{-- 🗑️ Delete Button (only if user has existing review) --}}
                    @if($existingReview)
                        <button wire:click="deleteReview" type="button"
                                class="shop-btn px-5 py-2 fw-semibold"
                                style="
                                    font-size: 15px;
                                    background: transparent;
                                    border: 2px solid var(--primary-color);
                                    color: var(--primary-color);
                                    transition: all 0.3s;
                                "
                                onmouseover="this.style.backgroundColor='var(--primary-color)'; this.style.color='#fff';"
                                onmouseout="this.style.backgroundColor='transparent'; this.style.color='var(--primary-color)';">
                            {{ __('website.delete_review') }}
                        </button>
                    @endif
                </div>
            </div>

        {{-- 🧾 Logged-in but didn’t buy --}}
        @elseif(Auth::check())
            <p class="text-muted">{{ __('website.purchase_before_review') }}</p>
        @endif

        {{-- 📋 Existing Reviews --}}
        @forelse ($product->productPreviews as $item)
            <div class="review-item mb-4 p-3 border rounded bg-white shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center">
                        {{-- <img src="{{ asset('assets/website/assets/images/homepage-one/aurthor-img-1.webp') }}"
                             alt="author-img"
                             class="rounded-circle me-3"
                             width="45"
                             height="45"> --}}
                        <div>
                            <h6 class="mb-1 fw-semibold">{{ $item->user->name }}</h6>
                            <small class="text-muted">
                                {{ $item->user->country->name ?? '' }},
                                {{ $item->user->city->name ?? '' }}
                            </small>
                        </div>
                    </div>

                    {{-- ⭐ Rating Display --}}
                    <div class="ratings d-flex align-items-center">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg width="18" height="18" viewBox="0 0 15 15"
                                 fill="{{ $i <= $item->rating ? '#FFA800' : '#ddd' }}"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.5 0L9.18386 5.18237H14.6329L10.2245 8.38525L11.9084 13.5676L7.5 10.3647L3.09161 13.5676L4.77547 8.38525L0.367076 5.18237H5.81614L7.5 0Z"/>
                            </svg>
                        @endfor
                        <small class="ms-1 text-muted">({{ $item->rating }})</small>
                    </div>
                </div>

                <p class="mb-0" style="font-size: 15px; line-height: 1.6;">
                    {{ $item->comment }}
                </p>
            </div>
        @empty
            <p class="text-muted">{{ __('website.no_reviews_yet') }}</p>
        @endforelse
    </div>
</div>

@script
<script>
    $wire.on('reviewSubmitted', (message) => {
        Swal.fire({
            position: "top-center",
            icon: "success",
            title: message,
            showConfirmButton: false,
            timer: 1500
        });
    });

    $wire.on('reviewDeleted', (message) => {
        Swal.fire({
            position: "top-center",
            icon: "success",
            title: message,
            showConfirmButton: false,
            timer: 1500
        });
    });
</script>
@endscript
