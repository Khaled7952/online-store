@php
    $rating = $rating ?? 0;
    $count = $count ?? 0;
    $fullStars = floor($rating);
    $fraction = $rating - $fullStars;
    $locale = app()->getLocale();
@endphp

<div class="ratings d-flex align-items-center gap-1 flex-wrap">
    {{-- stars --}}
    <span class="d-flex align-items-center">
        @for ($i = 1; $i <= 5; $i++)
            @if ($i <= $fullStars)
                {{-- full --}}
                <svg width="15" height="15" viewBox="0 0 15 15" fill="#FFA800" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.5 0L9.18386 5.18237H14.6329L10.2245 8.38525L11.9084 13.5676L7.5 10.3647L3.09161 13.5676L4.77547 8.38525L0.367076 5.18237H5.81614L7.5 0Z"/>
                </svg>
            @elseif($i == $fullStars + 1 && $fraction > 0)
                {{-- partial --}}
                <svg width="15" height="15" viewBox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="grad{{ $i }}"
                            x1="{{ $locale === 'ar' ? '100%' : '0%' }}"
                            y1="0%"
                            x2="{{ $locale === 'ar' ? '0%' : '100%' }}"
                            y2="0%">
                            <stop offset="{{ $fraction * 100 }}%" stop-color="#FFA800"/>
                            <stop offset="{{ $fraction * 100 }}%" stop-color="#ddd"/>
                        </linearGradient>
                    </defs>
                    <path d="M7.5 0L9.18386 5.18237H14.6329L10.2245 8.38525L11.9084 13.5676L7.5 10.3647L3.09161 13.5676L4.77547 8.38525L0.367076 5.18237H5.81614L7.5 0Z"
                          fill="url(#grad{{ $i }})" />
                </svg>
            @else
                {{-- empty --}}
                <svg width="15" height="15" viewBox="0 0 15 15" fill="#ddd" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.5 0L9.18386 5.18237H14.6329L10.2245 8.38525L11.9084 13.5676L7.5 10.3647L3.09161 13.5676L4.77547 8.38525L0.367076 5.18237H5.81614L7.5 0Z"/>
                </svg>
            @endif
        @endfor
    </span>

    {{-- text --}}
    @if ($count > 0)
        <span class="ms-1" style="font-size: 14px; color: var(--primary-color);">
            {{ number_format($rating, 1) }}/5
        </span>
        <span class="ms-1 text-muted" style="font-size: 13px;">
            ({{ $count }} {{ __('website.reviews_count') }})
        </span>
    @else
        <span class="ms-1 text-muted" style="font-size: 13px;">
            {{ __('website.no_reviews') }}
        </span>
    @endif
</div>
