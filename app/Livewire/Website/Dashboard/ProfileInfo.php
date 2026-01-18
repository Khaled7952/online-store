<?php

namespace App\Livewire\Website\Dashboard;

use Livewire\Component;
use App\Models\City;
use App\Models\Country;
use App\Models\Governrate;
use Livewire\Attributes\On;

class ProfileInfo extends Component
{
    public $screen = 'dashboard';

    public $name;
    public $phone;
    public $country_id;
    public $governorate_id;
    public $city_id;

    public $auth_user;

    public function mount($auth_user)
    {
        $this->auth_user       = $auth_user;
        $this->name            = $auth_user->name;
        $this->phone           = $auth_user->mobile;
        $this->country_id      = $auth_user->country->id ?? null;
        $this->governorate_id  = $auth_user->governorate->id ?? null;
        $this->city_id         = $auth_user->city->id ?? null;
    }

    #[On('personalSelectScreen')]
    public function selectScreen($screen)
    {
        $this->screen = $screen;
    }

    protected function rules()
    {
        return [
            'name'           => 'required|string|max:255',
            'phone'          => 'required|numeric',
            'country_id'     => 'required|exists:countries,id',
            'governorate_id' => 'required|exists:governrates,id',
            'city_id'        => 'required|exists:cities,id',
        ];
    }

    public function updateProfile()
    {
        $this->validate();

        $this->auth_user->update([
            'name'          => $this->name,
            'mobile'        => $this->phone,
            'country_id'    => $this->country_id,
            'governorate_id'=> $this->governorate_id,
            'city_id'       => $this->city_id,
        ]);

        $this->dispatch('profileUpdated', __('profile.profile_updated_successfully'));
    }

    public function render()
    {
        return view('livewire.website.dashboard.profile-info', [
            'countries'    => Country::all(),
            'governorates' => $this->country_id
                                ? Governrate::where('country_id', $this->country_id)->get()
                                : [],
            'cities'       => $this->governorate_id
                                ? City::where('governorate_id', $this->governorate_id)->get()
                                : [],
        ]);
    }
}
