<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;
    public $error = '';

    public function login()
    {
        $credentials = [
            'email' => $this->email,
            'password' => $this->password,
            'is_active' => true,
        ];

        if (Auth::guard('super_admin')->attempt($credentials, $this->remember)) {
            session()->regenerate();
            return redirect()->route('superadmin.dashboard');
        }

        $this->error = 'Invalid credentials or inactive account.';
    }

    public function render()
    {
        return view('livewire.super-admin.login')
        ->layout('components.layouts.auth', ['title' => 'Super Admin Login']);
    }
}
