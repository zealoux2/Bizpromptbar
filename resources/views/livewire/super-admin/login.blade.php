<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Super Admin Login</h2>

        @if ($error)
            <div class="mb-4 text-red-600">{{ $error }}</div>
        @endif

        <form wire:submit.prevent="login" class="space-y-4">
            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" wire:model.defer="email" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Password</label>
                <input type="password" wire:model.defer="password" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center">
                    <input type="checkbox" wire:model="remember" class="mr-2">
                    Remember Me
                </label>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Login</button>
        </form>
    </div>
</div>