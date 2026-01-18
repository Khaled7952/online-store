<?php

namespace App\Livewire\Website\Dashboard;

use Livewire\Component;

class Sidebar extends Component
{
    public $screen = 'dashboard';

    public function mount()
    {
        $this->screen = request()->get('tab', 'dashboard');

        $this->dispatch('dashboardSelectScreen', $this->screen);
        $this->dispatch('ordersSelectScreen', $this->screen);
        $this->dispatch('passwordSelectScreen', $this->screen);
        $this->dispatch('personalSelectScreen', $this->screen);
        $this->dispatch('addressSelectScreen', $this->screen);
        $this->dispatch('wishlistSelectScreen', $this->screen);
        $this->dispatch('reviewSelectScreen', $this->screen);
        $this->dispatch('trackingSelectScreen', $this->screen);
        $this->dispatch('returnsSelectScreen', $this->screen);
    }

    public function selectScreen($screen)
    {
        $this->screen = $screen;

        $this->dispatch('dashboardSelectScreen', $screen);
        $this->dispatch('ordersSelectScreen', $screen);
        $this->dispatch('passwordSelectScreen', $screen);
        $this->dispatch('personalSelectScreen', $screen);
        $this->dispatch('addressSelectScreen', $screen);
        $this->dispatch('wishlistSelectScreen', $screen);
        $this->dispatch('reviewSelectScreen', $screen);
        $this->dispatch('trackingSelectScreen', $screen);
        $this->dispatch('returnsSelectScreen', $screen);
    }

    public function render()
    {
        return view('livewire.website.dashboard.sidebar');
    }
}
