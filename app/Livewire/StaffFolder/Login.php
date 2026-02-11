<?php

namespace App\Livewire\StaffFolder;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $loginid;
    public $password;
    public $error;

    public function login()
    {
        $this->validate([
            'loginid' => 'required|string',
            'password' => 'required|string',
        ]);
        

        if (!Auth::guard('staff')->attempt([
            'loginid' => $this->loginid,
            'password' => $this->password,
            'status' => 'active'
        ])) {
            $this->error = 'Invalid credentials';
            return;
        }

        return redirect()->intended(route('staff.staff-dashboard'));
    }

    public function render()
    {
        return view('livewire.staff-folder.login')->layout('components.layouts.auth', ['title' => 'Staff Login']);
    }
}
