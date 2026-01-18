<?php

namespace App\Livewire\Website\Dashboard;

use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Hash;

class ChangePassword extends Component
{
    public $screen = 'dashboard';

    public $old_password;
    public $password;
    public $password_confirmation;

    #[On('passwordSelectScreen')]
    public function selectScreen($screen)
    {
        $this->screen = $screen;
    }

    public function updatePassword()
    {
        if (!auth('web')->check()) {
            return;
        }

        $this->validate([
            'old_password' => 'required',
            'password' => 'required|min:8|same:password_confirmation',
            'password_confirmation' => 'required',
        ]);

        $user = auth('web')->user();

        if (!Hash::check($this->old_password, $user->password)) {
            $this->dispatch('oldPasswordNotMatched', __('profile.old_password_not_matched'));
            return;
        }

        $user->update([
            'password' => bcrypt($this->password),
        ]);

        $user->refresh();

        $this->reset('old_password', 'password', 'password_confirmation');

        $this->dispatch('passwordChanged', __('profile.password_changed_successfully'));
    }

    public function render()
    {
        return view('livewire.website.dashboard.change-password');
    }
}
