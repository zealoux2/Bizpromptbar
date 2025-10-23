<?php

namespace App\Livewire\Store;

use Livewire\Component;

class StoreHome extends Component
{

    public function render()
    {

        return view('livewire.store.store-home')
            ->layout('components.layouts.storeapp');
    }
}
