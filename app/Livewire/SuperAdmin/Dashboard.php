<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;
use App\Models\Bar;
use App\Models\ProductTemplate;
use App\Models\Product;
use App\Models\User;

class Dashboard extends Component
{
    public $inactiveBars;
    public $totalProductTemplates;
    public $activeBars;
    public $totalUsers;

    public function mount()
    {
        $this->inactiveBars = Bar::where('bar_status', 'inactive')->count();
        $this->activeBars = Bar::where('bar_status', 'active')->count();
        $this->totalUsers = User::count();
        $this->totalProductTemplates = ProductTemplate::count();
    }

    public function render()
    {
        return view('livewire.super-admin.dashboard')
        ->layout('components.layouts.app.superadminheader', ['title' => 'Super Admin Dashboard']);
    }
}
