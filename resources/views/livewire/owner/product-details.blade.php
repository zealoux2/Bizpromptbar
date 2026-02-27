<div >
    <!-- Header Section -->
    <div class="mt-6">
        <div class="md:flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-[var(--mainColor)] rounded-lg shadow-md">
                    <i class="fas fa-box text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Product Details
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Manage your product inventory and details
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4 mt-5 md:mt-0">
                <flux:tooltip content="You can create, edit and delete products from this section." position="right" class="hidden md:block">
                    <flux:button icon="information-circle" icon:variant="outline" />
                </flux:tooltip>

                <a href="{{ route('dashboard.add-product') }}">
                    <button class="btn-primary flex items-center gap-2 cursor-pointer">
                        <i class="fas fa-plus"></i>
                        Add New Product
                    </button>
                </a>
            </div>

        </div>
    </div>

    <!-- Product Overview Card -->
    <div class="mt-6">
        <div class="bg-white rounded-xl shadow-soft p-6 border border-gray-100">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-chart-line text-[var(--mainColor)]"></i>
                        Product Overview
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">
                        Your product overview provides a snapshot of your store's inventory
                    </p>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="w-full bg-gray-200 rounded-full h-0.5 mb-6">
                <div class="bg-[var(--mainColor)] h-0.5 rounded-full transition-all duration-500" style="width: 45%"></div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div class="bg-white rounded-xl p-5 border border-green-200 shadow-card">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-3xl font-bold text-gray-800">{{ $this->stats->total ?? 0 }}</p>
                            <h3 class="text-gray-500 mt-1 text-sm font-medium">Total Products</h3>
                        </div>
                        <div class="flex items-center p-3 rounded-xl bg-green-100">
                            <i class="fas fa-cart-shopping text-green-600 text-lg"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-5 border border-yellow-200 shadow-card">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-3xl font-bold text-gray-800">{{ $this->stats->available ?? 0 }}</p>
                            <h3 class="text-gray-500 mt-1 text-sm font-medium">Total Available Products</h3>
                        </div>
                        <div class="flex items-center p-3 rounded-xl bg-yellow-100">
                            <i class="fas fa-cart-arrow-down text-yellow-600 text-lg"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-5 border border-red-200 shadow-card">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-3xl font-bold text-gray-800">{{ $this->stats->unavailable ?? 0 }}</p>
                            <h3 class="text-gray-500 mt-1 text-sm font-medium">Out Of Stock</h3>
                        </div>
                        <div class="flex items-center p-3 rounded-xl bg-red-100">
                            <i class="fas fa-shop-slash text-red-600 text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Products Management Section -->
    <div x-data="{ openAll: false }" class="mt-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">

            <!-- Header / Filters -->
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50/50">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        @if(count($selectedProducts) > 0)
                            <button onclick="confirmBulkDelete()"
                                @if(empty($selectedProducts)) disabled @endif
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-red-700 bg-red-50 border border-red-200 rounded-md hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete Selected ({{ count($selectedProducts) }})
                            </button>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <select wire:model.live="productStatus" 
                            class="pl-3 pr-8 py-2 text-sm border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Filter By Status</option>
                            <option value="available">Available</option>
                            <option value="unavailable">Unavailable</option>
                            <option value="finished">Finished</option>
                        </select>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" wire:model.live="search"
                                class="pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 w-64"
                                placeholder="Search products..." />
                        </div>

                        <select wire:model.live="perPage" 
                            class="pl-3 pr-8 py-2 text-sm border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <option value="10">10 per page</option>
                            <option value="25">25 per page</option>
                            <option value="50">50 per page</option>
                            <option value="100">100 per page</option>
                        </select>

                        <div class="flex items-center border border-gray-300 rounded-md overflow-hidden bg-white">
                            <button
                                wire:click="$set('viewMode', 'grouped')"
                                class="px-3 py-2 text-sm transition-colors duration-150"
                                :class="{
                                    'bg-gray-100 text-gray-900': @js($viewMode === 'grouped'),
                                    'text-gray-500 hover:text-gray-700 hover:bg-gray-50': @js($viewMode !== 'grouped')
                                }"
                            >
                                <i class="fas fa-layer-group"></i>
                            </button>
                            <div class="w-px h-5 bg-gray-300"></div>
                            <button
                                wire:click="$set('viewMode', 'table')"
                                class="px-3 py-2 text-sm transition-colors duration-150"
                                :class="{
                                    'bg-gray-100 text-gray-900': @js($viewMode === 'table'),
                                    'text-gray-500 hover:text-gray-700 hover:bg-gray-50': @js($viewMode !== 'table')
                                }"
                            >
                                <i class="fas fa-table"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GROUPED VIEW -->
            @if ($viewMode === 'grouped')
                <div x-show="@js($viewMode === 'grouped')" x-cloak class="p-6">
                    <div class="space-y-4">
                        @forelse ($groupedProducts as $category => $products)
                            <div x-data="{ open: false }" x-init="open = $root.__x.$data.openAll" class="border border-gray-200 rounded-lg bg-white overflow-hidden">
                                <!-- header -->
                                <div @click="open = !open" 
                                    class="flex items-center justify-between px-5 py-4 cursor-pointer hover:bg-gray-50 transition-colors duration-150 border-b border-gray-200"
                                    :class="{ 'border-b-transparent': !open }">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" 
                                            :class="{ 'rotate-90': open }"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                        <h3 class="text-base font-medium text-gray-900">{{ $category }}</h3>
                                    </div>
                                    <span class="text-xs text-gray-600 bg-gray-100 px-2.5 py-1 rounded-full">{{ $products->count() }} products</span>
                                </div>

                                <!-- table -->
                                <div x-show="open" x-collapse>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
                                            <thead class="bg-gray-50">
                                                <tr class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    <th class="px-4 py-3 text-center w-12">
                                                        <input type="checkbox" wire:model.live="selectAll" 
                                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                                    </th>
                                                    <th class="px-4 py-3 text-left">Image</th>
                                                    <th class="px-4 py-3 text-left">Product Name</th>
                                                    <th class="px-4 py-3 text-left">Cost (Per 1)</th>
                                                    <th class="px-4 py-3 text-left">Price</th>
                                                    <th class="px-4 py-3 text-left">Profit</th>
                                                    <th class="px-4 py-3 text-left">Status</th>
                                                    <th class="px-4 py-3 text-left">Popularity</th>
                                                    <th class="px-4 py-3 text-center w-20">Actions</th>
                                                </tr>
                                            </thead>

                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @foreach ($products as $product)
                                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                        <td class="px-4 py-3 text-center">
                                                            <input type="checkbox" wire:model.live="selectedProducts" value="{{ $product->id }}" 
                                                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                                        </td>

                                                        <td class="px-4 py-3">
                                                            <img src="{{ asset('storage/' . ($product->image ?? '')) }}" alt="" 
                                                                class="w-10 h-10 object-cover rounded-md border border-gray-200">
                                                        </td>

                                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $product->name }}</td>

                                                        <td class="px-4 py-3 text-sm text-gray-600">{{ auth()->user()->currency }}{{ number_format($product->cost_price ?? 0, 2) }}</td>

                                                        <td class="px-4 py-3 text-sm text-gray-600">{{ auth()->user()->currency }}{{ number_format($product->price ?? 0, 2) }}</td>

                                                        <td class="px-4 py-3 text-sm font-medium text-green-600">{{ auth()->user()->currency }}{{ number_format(($product->price ?? 0) - ($product->cost_price ?? 0), 2) }}</td>

                                                        <td class="px-4 py-3">
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                                {{ $product->status == 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                                {{ ucfirst($product->status) }}
                                                            </span>
                                                        </td>
                                                        
                                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $product->popularity }}</td>
                                                        
                                                        <td class="px-4 py-3 text-center relative" x-data="{ open: false }">
                                                            <button @click="open = !open" 
                                                                class="p-1.5 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                                                </svg>
                                                            </button>

                                                            <div x-show="open" @click.outside="open = false" 
                                                                x-transition:enter="transition ease-out duration-100"
                                                                x-transition:enter-start="transform opacity-0 scale-95"
                                                                x-transition:enter-end="transform opacity-100 scale-100"
                                                                x-transition:leave="transition ease-in duration-75"
                                                                x-transition:leave-start="transform opacity-100 scale-100"
                                                                x-transition:leave-end="transform opacity-0 scale-95"
                                                                class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50 text-left">
                                                                <a href="{{ route('dashboard.edit_product_details', $product->id) }}" 
                                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                                                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                    </svg>
                                                                    Edit
                                                                </a>
                                                                <div class="border-t border-gray-100"></div>
                                                                <button onclick="confirmDelete({{ $product->id }})" 
                                                                    class="w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                    </svg>
                                                                    Delete
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 bg-white rounded-lg border border-gray-200">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
                                <p class="mt-1 text-sm text-gray-500">Add your first product to get started</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @else
                <!-- TABLE VIEW (paginated) -->
                <div x-show="@js($viewMode === 'table')" x-cloak>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
                            <thead class="bg-gray-50">
                                <tr class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <th class="px-4 py-3 text-center w-12">
                                        <input type="checkbox" wire:model.live="selectAll" 
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    </th>
                                    <th class="px-4 py-3 text-left">Image</th>
                                    <th class="px-4 py-3 text-left">Product Name</th>
                                    <th class="px-4 py-3 text-left">Category</th>
                                    <th class="px-4 py-3 text-left">Cost Price</th>
                                    <th class="px-4 py-3 text-left">Selling Price</th>
                                    <th class="px-4 py-3 text-left">Profit</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-left">Popularity</th>
                                    <th class="px-4 py-3 text-center w-20">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($getallproductdetails as $product)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-4 py-3 text-center">
                                            <input type="checkbox" wire:model.live="selectedProducts" value="{{ $product->id }}" 
                                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <img src="{{ asset('storage/' . ($product->image ?? '')) }}" alt="{{ $product->name }}" 
                                                class="w-10 h-10 object-cover rounded-md border border-gray-200">
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $product->productcategory?->name ?? 'Uncategorized' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ auth()->user()->currency }}{{ number_format($product->cost_price ?? 0, 2) }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ auth()->user()->currency }}{{ number_format($product->price ?? 0, 2) }}</td>
                                        <td class="px-4 py-3 text-sm font-medium text-green-600">{{ auth()->user()->currency }}{{ number_format(($product->price ?? 0) - ($product->cost_price ?? 0), 2) }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                {{ $product->status == 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($product->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $product->popularity }}</td>
                                        
                                        <td class="px-4 py-3 text-center relative" x-data="{ open: false }">
                                            <button @click="open = !open" 
                                                class="p-1.5 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                                </svg>
                                            </button>

                                            <div x-show="open" @click.outside="open = false" 
                                                x-transition:enter="transition ease-out duration-100"
                                                x-transition:enter-start="transform opacity-0 scale-95"
                                                x-transition:enter-end="transform opacity-100 scale-100"
                                                x-transition:leave="transition ease-in duration-75"
                                                x-transition:leave-start="transform opacity-100 scale-100"
                                                x-transition:leave-end="transform opacity-0 scale-95"
                                                class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50 text-left">
                                                <a href="{{ route('dashboard.edit_product_details', $product->id) }}" 
                                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    Edit
                                                </a>
                                                <div class="border-t border-gray-100"></div>
                                                <button onclick="confirmDelete({{ $product->id }})" 
                                                    class="w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                
                                @empty
                                    <tr>
                                        <td colspan="10" class="px-4 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center text-gray-500">
                                                <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                                </svg>
                                                <p class="mt-2 text-sm font-medium text-gray-900">No products found</p>
                                                <p class="text-sm text-gray-500">Add your first product to get started</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            Showing 
                            <span class="font-medium">{{ $getallproductdetails->firstItem() ?? 0 }}</span>
                            to 
                            <span class="font-medium">{{ $getallproductdetails->lastItem() ?? 0 }}</span>
                            of 
                            <span class="font-medium">{{ $getallproductdetails->total() ?? 0 }}</span>
                            products
                        </div>

                        <div class="flex items-center space-x-2">
                            {{ $getallproductdetails->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>


    <script>
        document.addEventListener('livewire:init', () => {

            // SINGLE DELETE (unchanged)
            window.confirmDelete = function(productId) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "No, cancel!"
                }).then((result) => {
                    if (result.isConfirmed) {

                        Swal.fire({
                            title: "Deleting...",
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });

                        Livewire.dispatch("delete-product-confirmed", { productId });
                    }
                });
            };

            // ✅ BULK DELETE CONFIRM (THIS IS NEW)
            window.confirmBulkDelete = function () {
                Swal.fire({
                    title: "Delete selected products?",
                    text: "This action cannot be undone!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete them!",
                    cancelButtonText: "Cancel"
                }).then((result) => {
                    if (result.isConfirmed) {

                        Swal.fire({
                            title: "Deleting...",
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });

                        // 🔥 CALL YOUR EXISTING METHOD
                        Livewire.find(
                            document.querySelector('[wire\\:id]').getAttribute('wire:id')
                        ).call('deleteSelected');
                    }
                });
            };

        });
    </script>


    @if (session()->has('deleted'))
        <script>
            Swal.fire({
                icon: "success",
                timerProgressBar: true,
                title: "{{ session('deleted') }}",
                showConfirmButton: false,
                timer: 1500, 
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
        </script>
    @endif

</div>
