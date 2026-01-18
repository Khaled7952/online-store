<div>
    <form action="{{ route('website.checkout.post') }}" method="post">
        @csrf


        <div class="checkout-wrapper">
            <div class="account-section billing-section">
                <h5 class="wrapper-heading">{{ __('website.shipping_address') }}</h5>
                <div class="review-form">

                    <div class="account-inner-form">
                        <div class="review-form-name">
                            <label for="fname" class="form-label">{{ __('website.first_name') }}*</label>
                            <input name="first_name" type="text" id="fname" class="form-control"
                                placeholder="{{ __('website.first_name') }}">
                            @error('first_name')
                                <span class="text-danger textdn">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="review-form-name">
                            <label for="lname" class="form-label">{{ __('website.last_name') }}*</label>
                            <input name="last_name" type="text" id="lname" class="form-control"
                                placeholder="{{ __('website.last_name') }}">
                            @error('last_name')
                                <span class="text-danger textdn">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="account-inner-form">
                        <div class="review-form-name">
                            <label for="email" class="form-label">{{ __('website.email') }}*</label>
                            <input name="user_email" type="email" id="email" class="form-control"
                                placeholder="user@gmail.com">
                            @error('user_email')
                                <span class="text-danger textdn">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="review-form-name">
                            <label for="phone" class="form-label">{{ __('website.phone') }}*</label>
                            <input name="user_phone" type="tel" id="phone" class="form-control"
                                style="text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};"
                                placeholder="{{ app()->getLocale() === 'ar' ? 'يبدأ بـ (05********)' : 'Start with (05********)' }}">
                            @error('user_phone')
                                <span class="text-danger textdn textdn">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('website.country') }}</label>
                        <input type="text" name="country_name" class="form-control"
                            value="{{ app()->getLocale() === 'ar' ? 'السعودية' : 'Saudi Arabia' }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="governorate_id" class="form-label">{{ __('website.governorate') }}</label>
                        <select name="governorate_id" wire:model.live="governorateId" class="form-control"
                            id="governorate_id">
                            <option value="" selected>{{ __('website.select_governorate') }}</option>
                            @foreach ($governorates as $governorate)
                                <option value="{{ $governorate->id }}">{{ $governorate->name }}</option>
                            @endforeach
                        </select>
                        @error('governorate_id')
                            <span class="text-danger textdn">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="city_id" class="form-label">{{ __('website.city') }}</label>
                        <select name="city_id" wire:model.live="cityId" class="form-control" id="city_id">
                            <option value="" selected>{{ __('website.select_city') }}</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>


                        @error('city_id')
                            <span class="text-danger textdn">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="street" class="form-label">{{ __('website.street_name') }}</label>
                        <input name="street" type="text" id="street" class="form-control"
                            placeholder="{{ __('website.street_name') }}">
                        @error('street')
                            <span class="text-danger textdn">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="note" class="form-label">{{ __('website.notice') }}</label>
                        <input name="note" type="text" id="note" class="form-control"
                            placeholder="{{ __('website.notice') }}">
                        @error('note')
                            <span class="text-danger textdn">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>

            <button type="submit" class="shop-btn">{{ __('website.place_order_now') }}</button>
        </div>
    </form>

</div>
