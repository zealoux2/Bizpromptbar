<?php

namespace App\Livewire\Owner;

use Livewire\Component;

class QrcodeManagement extends Component
{
    
    public function render()
    {
        return view('livewire.owner.qrcode-management')->layout('components.layouts.ownerapp', [
            'title' => 'Staff Management'
        ]);
    }
}
