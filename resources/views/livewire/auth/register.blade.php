<?php

use App\Models\User;
use App\Models\Bar;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $phone_number = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $bar_name = '';
    public string $bar_address = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone_number' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'bar_name' => ['required', 'string', 'max:255', 'unique:bars,name'],
            'bar_address' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $validated['password'] = Hash::make($validated['password']);

            // Create the user first
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone_number' => $validated['email'],
                'password' => $validated['password'],
            ]);

            // Generate bar subdomain
            $slug = Str::slug($validated['bar_name']);
            $baseDomain = config('app.domain', 'bizpromptbar.shop');
            $subdomain = "{$slug}.{$baseDomain}";

            // Create the bar
            $bar = Bar::create([
                'name' => $validated['bar_name'],
                'slug' => $slug,
                'address' => $validated['bar_address'],
                'subdomain' => $subdomain,
                'owner_id' => $user->id,
            ]);

            // Link user to bar
            $user->update(['bar_id' => $bar->id]);

            event(new Registered($user));
            Auth::login($user);
            Session::regenerate();

            // Redirect to the main dashboard
            $this->redirect(route('dashboard'), navigate: true);
        });
    }
};
?>


<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="register" class="flex flex-col gap-6">
        <!-- Name -->
        <flux:input
            wire:model="name"
            :label="__('Name')"
            type="text"
            required
            autofocus
            autocomplete="name"
            :placeholder="__('Full name')"
        />

        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('Email address')"
            type="email"
            required
            autocomplete="email"
            placeholder="email@example.com"
        />

        <!-- Email Address -->
        <flux:input
            wire:model="phone_number"
            :label="__('Phone number')"
            type="tel"
            required
            autocomplete="tel"
            placeholder="+2348012345678"
        />

        <!-- Bar Name -->
        <flux:input
            wire:model="bar_name"
            :label="__('Bar Name')"
            type="text"
            required
            placeholder="e.g. Ballers Lounge"
        />

        <!-- Bar Address -->
        <flux:input
            wire:model="bar_address"
            :label="__('Bar Address')"
            type="text"
            required
            placeholder="e.g. 24 New Haven Road, Enugu"
        />


        <!-- Password -->
        <flux:input
            wire:model="password"
            :label="__('Password')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('Password')"
            viewable
        />

        <!-- Confirm Password -->
        <flux:input
            wire:model="password_confirmation"
            :label="__('Confirm password')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('Confirm password')"
            viewable
        />

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                {{ __('Create account') }}
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
        <span>{{ __('Already have an account?') }}</span>
        <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
    </div>
</div>
