<div class="">
    <div class=" bg-white rounded-2xl shadow-lg p-6">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-900">Staff Login</h1>
            <p class="text-sm text-gray-500">Sign in with your phone number</p>
        </div>

        @if($error)
            <div class="mb-4 text-sm text-red-600 bg-red-50 rounded-lg p-3">
                {{ $error }}
            </div>
        @endif

        <form wire:submit.prevent="login" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Login ID
                </label>
                <input type="text" wire:model.defer="loginid"
                    class="w-full rounded-md border py-3 px-4 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Enter your login ID"
                >
                @error('loginid')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input
                    type="password"
                    wire:model.defer="password"
                    class="w-full rounded-md border py-3 px-4 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                @error('phone_number')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-semibold transition"
            >
                Login
            </button>
        </form>
    </div>
</div>
