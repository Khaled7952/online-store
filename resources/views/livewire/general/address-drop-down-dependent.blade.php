<div>
    {{-- الدولة --}}
    <div class="form-group mb-3">
        <input type="hidden" name="country_id" value="{{ optional($country)->id }}">
        <input type="text"
               class="form-control"
               value="{{ optional($country)->name }}"
               placeholder="{{ __('website.select_country_placeholder') }}"
               readonly
               style="background-color: #f8f9fa; cursor: not-allowed;">
        @error('country_id')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    {{-- المحافظة --}}
    <div class="form-group mb-3">
        <select name="governorate_id" wire:model.live="governorateId" class="form-control" id="governorate_id">
            <option value="">{{ __('website.select_governorate_placeholder') }}</option>
            @foreach ($governrates as $governorate)
                <option value="{{ $governorate->id }}">{{ $governorate->name }}</option>
            @endforeach
        </select>
        @error('governorate_id')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    {{-- المدينة --}}
    <div class="form-group mb-3">
        <select name="city_id" wire:model="cityId" class="form-control" id="city_id">
            <option value="">{{ __('website.select_city_placeholder') }}</option>
            @foreach ($cities as $city)
                <option value="{{ $city->id }}">{{ $city->name }}</option>
            @endforeach
        </select>
        @error('city_id')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>
