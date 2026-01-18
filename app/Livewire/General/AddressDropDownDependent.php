<?php

namespace App\Livewire\General;

use App\Models\City;
use App\Models\Country;
use App\Models\Governrate;
use Livewire\Component;

class AddressDropDownDependent extends Component
{
    public $countryId;
    public $governorateId = '';
    public $cityId = '';

    public function mount($defaultCountryId = null)
    {
        if ($defaultCountryId) {
            $this->countryId = $defaultCountryId;
        } else {
            $firstCountry = Country::select('id','name')->first();
            $this->countryId = optional($firstCountry)->id;
        }
    }

    public function updatedGovernorateId()
    {
        $this->cityId = '';
    }

    public function render()
    {
        $country    = $this->countryId ? Country::select('id','name')->find($this->countryId) : null;
        $governrates = $this->countryId
            ? Governrate::select('id','name')->where('country_id', $this->countryId)->get()
            : collect();

        $cities = $this->governorateId
            ? City::select('id','name')->where('governorate_id', $this->governorateId)->get()
            : collect();

        return view('livewire.general.address-drop-down-dependent', compact('country','governrates','cities'));
    }
}
