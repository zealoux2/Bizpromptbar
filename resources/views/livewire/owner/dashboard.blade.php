<div class="space-y-6">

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
                        {{ $totalProductInStock }}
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


        
    <!-- Search and Filters Order Summary and Tables-->
    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 mb-6 space-y-8 border">

        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-green-600 rounded-lg shadow">
                    <i class="fas fa-users text-white text-lg"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Recent Transactions</h2>
                    <p class="text-gray-500 text-sm mt-1">All sales transactions for the selected period</p>
                </div>
            </div>
            <div class="text-sm text-gray-500">
                {{ $orders->count() }} {{ Str::plural('record', $orders->count()) }} found
            </div>
        </div>

        <!-- Orders List: keep your original table markup and styling, server-render rows -->
        <div class="bg-gray-50 rounded-md shadow-soft border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-3 text-left font-semibold text-gray-700">Date</th>
                            <th class="px-3 py-3 text-left font-semibold text-gray-700">Transaction ID</th>
                            <th class="px-3 py-3 text-left font-semibold text-gray-700">Staff</th>
                            <th class="px-3 py-3 text-center font-semibold text-gray-700">Products</th>
                            <th class="px-3 py-3 text-center font-semibold text-gray-700">Total</th>
                            <th class="px-3 py-3 text-center font-semibold text-gray-700">Remitted</th>
                            <th class="px-3 py-3 text-center font-semibold text-gray-700">Balance</th>
                            <th class="px-3 py-3 text-center font-semibold text-gray-700">Payment</th>
                            <th class="px-3 py-3 text-center font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        {{-- Server rendered rows from Livewire pagination --}}
                        @foreach ($orders as $order)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <!-- Date -->
                                <td class="px-3 py-3 text-gray-600">{{ $order->created_at->toDateString() }}</td>

                                <!-- Transaction ID -->
                                <td class="px-3 py-3 font-medium text-gray-800">{{ $order->order_number ?? 'N/A' }}</td>

                                <!-- Staff -->
                                <td class="px-3 py-3 text-gray-700 font-medium">{{ optional($order->staff)->name ?? 'Unknown Staff' }}</td>

                                <!-- Products: keep Alpine dropdown per-row -->
                                <td class="px-3 py-3 text-center" x-data="{ open: false }">
                                    <button @click="open = !open"
                                            class="text-yellow-600 hover:underline text-xs font-medium">
                                        View Products
                                    </button>

                                    <div x-show="open"
                                        @click.outside="open = false"
                                        x-transition
                                        class="absolute z-20 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg p-3 w-60 text-left">
                                        @foreach ($order->items as $item)
                                            <div class="flex justify-between text-sm text-gray-700 py-1 border-b border-gray-100 last:border-none">
                                                <span>{{ optional($item->product)->name }}</span>
                                                <span>{{ $item->quantity }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <!-- Total -->
                                <td class="px-3 py-3 text-center font-semibold text-gray-800">
                                    ₦{{ number_format($order->total_amount, 2) }}
                                </td>

                                <!-- Remitted -->
                                <td class="px-3 py-3 text-center text-green-600 font-medium">
                                    ₦{{ number_format($order->amount_remitted ?? 0, 2) }}
                                </td>

                                <!-- Balance -->
                                <td class="px-3 py-3 text-center font-medium {{ ($order->total_amount - ($order->amount_remitted ?? 0)) > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    ₦{{ number_format($order->total_amount - ($order->amount_remitted ?? 0), 2) }}
                                </td>

                                <!-- Payment -->
                                <td class="px-3 py-3 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        {{ in_array(strtolower($order->payment_method ?? ''), ['cash']) ? 'bg-green-100 text-green-700' : (in_array(strtolower($order->payment_method ?? ''), ['pos']) ? 'bg-blue-100 text-blue-700' : (in_array(strtolower($order->payment_method ?? ''), ['transfer']) ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600')) }}">
                                        {{ $order->payment_method ?? 'N/A' }}
                                    </span>
                                </td>

                                <!-- Status -->
                                <td class="px-3 py-3 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $order->status ?? 'Pending' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Empty state handled by server-side loop; if none, pagination will show empty --}}
            @if ($orders->count() === 0)
                <div class="text-center py-10 text-gray-500">
                    <i class="fas fa-inbox text-3xl text-gray-300 mb-3"></i>
                    <p>No orders found</p>
                </div>
            @endif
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
