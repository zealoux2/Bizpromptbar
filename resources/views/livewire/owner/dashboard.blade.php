<div class="">

    <div class="mt-2 flex justify-between">
        <h1 class="md:text-2xl text-xl font-semibold text-gray-600 pt-1.5">
            Hello, {{ auth()->user()->name }}!
        </h1>

        @if($bar->bar_status === 'active')
            <a class="flex items-center gap-2 btn-primary" href="http://{{ $bar->subdomain ?? 'N/A' }}" target="_blank">
                <i class="fa-solid fa-eye pr-2"></i> View Website
            </a>
        @endif
    </div>


    <div class="mt-3 shadow-sm p-3 md:p-4 border border-indigo-200 bg-white rounded-md">
        <h3 class="text-gray-600 text-lg font-semibold">
            Business Summary
        </h3>
        <div class="w-48 bg-gray-200 rounded-full h-1 mb-2">
            <div class="bg-indigo-600 h-1 rounded-full animate-pulse" style="width: 45%"></div>
        </div>

        <p class="text-gray-500 text-sm mb-4">
            Your business summary provides an overview of your shop's performance, including product availability, sales, and visitor statistics. This helps you track your business growth and make informed decisions.
        </p>

        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-2 gap-3 mb-8">
            <div class="bg-green-50 rounded-lg p-4 border border-green-500 ">
                <div class="text-center">
                    <h3 class="text-gray-500  text-sm">Total Product In Stock</h3>    
                    <p class="md:text-2xl text-lg font-bold mt-1 text-gray-700 ">
                        {{ $totalProductInStock ?? '0' }}
                    </p>
                </div>
            </div>

            <div class="bg-indigo-50  rounded-lg p-4 border border-blue-500 ">
                <div class=" text-center">
                    <h3 class="text-gray-600  text-sm">Out Of Stock</h3>
                    <p class="md:text-2xl text-lg font-bold mt-1 text-gray-700 overflow-x-auto">
                        {{ $totalProductOutOfStock ?? '0' }}
                    </p>
                </div>
            </div>
        </div>
        
        <flux:separator text="Shop Website Overview"/>

        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-3 my-5">
            <div class="flex items-center gap-3">
                <div>
                    <label class="text-sm text-gray-600">From:</label>
                    <input type="date" wire:model="fromDate"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-green-200" />
                </div>

                <div>
                    <label class="text-sm text-gray-600">To:</label>
                    <input type="date" wire:model="toDate"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-green-200" />
                </div>
            </div>

            <div class="text-gray-500 text-sm mt-2 md:mt-0">
                <i class="fas fa-calendar"></i>
                @if ($fromDate && $toDate)
                    Showing results from <strong>{{ $fromDate }}</strong> to <strong>{{ $toDate }}</strong>
                @elseif ($fromDate)
                    Showing results for <strong>{{ $fromDate }}</strong>
                @else
                    Showing <strong>All Time</strong> results
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 my-8">
            <div class="bg-white rounded-lg p-4 border border-green-600">
                <div class="flex justify-between">
                    <div>
                        <h3 class="text-gray-500 text-sm">Total Sales</h3>
                        <p class="text-2xl font-bold mt-1 text-gray-800">
                            {{ $user->currency ?? '₦' }}{{ number_format($filteredStats['sales'], 2) }}
                        </p>
                    </div>
                    <div class="flex items-center p-2 rounded-lg bg-green-100">
                        <i class="fas fa-cart-shopping text-green-600 text-md"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 border border-yellow-600">
                <div class="flex justify-between">
                    <div>
                        <h3 class="text-gray-500 text-sm">Total Profit</h3>
                        <p class="text-2xl font-bold mt-1 text-gray-800">
                            {{ $user->currency ?? '₦' }}{{ number_format($filteredStats['profit'], 2) }}
                        </p>
                    </div>
                    <div class="flex items-center p-2 rounded-lg bg-yellow-100">
                        <i class="fas fa-arrow-trend-up text-yellow-600 text-md"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 border border-red-600">
                <div class="flex justify-between">
                    <div>
                        <h3 class="text-gray-500 text-sm">Total Loss</h3>
                        <p class="text-2xl font-bold mt-1 text-gray-800">
                            {{ $user->currency ?? '₦' }}{{ number_format($filteredStats['loss'], 2) }}
                        </p>
                    </div>
                    <div class="flex items-center p-2 rounded-lg bg-red-100">
                        <i class="fas fa-arrow-trend-down text-red-600 text-md"></i>
                    </div>
                </div>
            </div>

            
            <div class="bg-white  rounded-lg p-4 border border-blue-600 ">
                <div class="flex justify-between">
                    <div class="">
                        <h3 class="text-gray-500  text-sm">Website Visits</h3>
                        <p class="text-2xl font-bold mt-1 text-gray-800 "></p>
                    </div>

                    <div class="flex items-center p-2 rounded-lg bg-blue-100">
                        <i class="fas fa-users text-blue-600 text-md"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>



    <h1 class="text-2xl font-bold">Welcome, {{ $user->name }}</h1>

    <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow space-y-2">
        <h2 class="text-xl font-semibold">Your Bar</h2>
        <p><strong>Name:</strong> {{ $bar->name ?? 'N/A' }}</p>
        <p><strong>Address:</strong> {{ $bar->address ?? 'N/A' }}</p>
        <p><strong>Subdomain:</strong> {{ $bar->subdomain ?? 'N/A' }}</p>
        <p><strong>Phone:</strong> {{ $bar->phone_number ?? 'N/A' }}</p>
    </div>

    <div>
        <flux:button wire:navigate href="" variant="primary">
            Edit Bar Details
        </flux:button>
    </div>
</div>
