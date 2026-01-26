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
    <div x-data="{ openAll: false }" class="mt-6">
        <div class="bg-white rounded-xl shadow-soft p-4 md:p-6 border border-[var(--mainColor)] border-b-4">

            <!-- Header / Filters -->
            <div class="mb-6">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    @if(count($selectedProducts) > 0)
                        <button onclick="confirmBulkDelete()"
                            @if(empty($selectedProducts)) disabled @endif
                            class="bg-red-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-red-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            Delete Selected ({{ count($selectedProducts) }})
                        </button>
                    @endif

                    <select wire:model.live="productStatus" class="border-gray-300 text-sm border rounded-lg px-3 h-10 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                        <option value="">Filter By Status</option>
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                        <option value="finished">Finished</option>
                    </select>

                    <input type="text" wire:model.live="search"
                        class="border-gray-300 border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                        placeholder="Search products..." />

                    <select wire:model="perPage" class="border border-gray-300 rounded-lg h-10 px-3 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>

                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600">View:</label>
                        <select wire:model.live="viewMode" class="border border-gray-300 rounded-lg h-10 px-3 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                            <option value="grouped">Grouped</option>
                            <option value="table">Table</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- GROUPED VIEW -->
            @if ($viewMode === 'grouped')
                <div x-show="@js($viewMode === 'grouped')" x-cloak>
                    <div class="space-y-4">
                        @forelse ($groupedProducts as $category => $products)
                            <div x-data="{ open: false }" x-init="open = $root.__x.$data.openAll" class="border border-gray-200 rounded bg-white shadow-card overflow-hidden">
                                <!-- header -->
                                <div @click="open = !open" class="flex items-center justify-between px-5 py-4 cursor-pointer bg-white-50 hover:bg-[var(--terColor)] transition-colors duration-200">
                                    <div class="flex items-center gap-3">
                                        <i class="fa-solid fa-chevron-right text-xs text-blue-400"></i>
                                        <h3 class="text-lg font-semibold text-gray-800">{{ $category }}</h3>
                                    </div>
                                    <span class="text-sm text-gray-50 bg-[var(--mainColor)] px-3 py-1 rounded-full">{{ $products->count() }} products</span>
                                </div>

                                <!-- table -->
                                <div x-show="open" x-collapse class="overflow-x-auto">
                                    <table class="min-w-full bg-white">
                                        <thead class="bg-gray-50 text-gray-700 text-xs border-b border-gray-200">
                                            <tr>
                                                <th class="p-4 text-center">
                                                    <input type="checkbox" wire:model.live="selectAll" class="rounded border-gray-300"
                                                    >
                                                </th>
                                                <th class="p-4 text-left font-medium">Image</th>
                                                <th class="p-4 text-left font-medium">Product Name</th>
                                                <!-- <th class="p-4 text-center font-medium">Qty</th> -->
                                                <th class="p-4 text-left font-medium">Cost (Per 1)</th>
                                                <th class="p-4 text-left font-medium">Price</th>
                                                <th class="p-4 text-left font-medium">Profit</th>
                                                <th class="p-4 text-left font-medium">Status</th>
                                                <th class="p-4 text-left font-medium">Popularity</th>
                                                <th class="p-4 text-center font-medium">Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody class="text-gray-600 text-sm divide-y divide-gray-100">
                                            @foreach ($products as $product)
                                                <tr class="hover:bg-blue-50 transition-colors duration-150">
                                                    <td class="p-4 text-center">
                                                        <input type="checkbox" wire:model.live="selectedProducts" value="{{ $product->id }}" class="rounded border-gray-300">
                                                    </td>

                                                    <td class="p-4">
                                                        <img src="{{ asset('storage/' . ($product->image ?? '')) }}" alt="" class="w-12 h-12 object-cover rounded-lg border border-gray-200">
                                                    </td>

                                                    <td class="p-4 font-medium text-gray-800">{{ $product->name }}</td>

                                                    <!-- <td class="p-4 text-center">
                                                        <span class="{{ $product->quantity > 5 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-2 py-1 rounded-full text-xs font-medium">
                                                            {{ $product->quantity }}
                                                        </span>
                                                    </td> -->

                                                    <td class="p-4">
                                                        <div class="font-medium">{{ auth()->user()->currency }}{{ number_format($product->cost_price ?? 0, 2) }}</div>
                                                        <!-- <div class="text-xs text-gray-500 mt-1 border-t pt-1">
                                                            Total: {{ auth()->user()->currency }}{{ number_format(($product->cost_price ?? 0) * ($product->quantity ?? 0), 2) }}
                                                        </div> -->
                                                    </td>

                                                    <td class="p-4">
                                                        <div class="font-medium">{{ auth()->user()->currency }}{{ number_format($product->price ?? 0, 2) }}</div>
                                                        <!-- <div class="text-xs text-gray-500 mt-1 border-t pt-1">
                                                            Total: {{ auth()->user()->currency }}{{ number_format(($product->price ?? 0) * ($product->quantity ?? 0), 2) }}
                                                        </div> -->
                                                    </td>

                                                    <td class="p-4">
                                                        <div class="font-medium text-green-600">{{ auth()->user()->currency }}{{ number_format(($product->price ?? 0) - ($product->cost_price ?? 0), 2) }}</div>
                                                        <!-- <div class="text-xs text-gray-500 mt-1 border-t pt-1">
                                                            Total: {{ auth()->user()->currency }}{{ number_format((($product->price ?? 0) - ($product->cost_price ?? 0)) * ($product->quantity ?? 0), 2) }}
                                                        </div> -->
                                                    </td>

                                                    <td class="p-4">
                                                        <span class="{{ $product->status == 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-2 py-1 rounded-full text-xs font-medium">
                                                            {{ ucfirst($product->status) }}
                                                        </span>
                                                    </td>
                                                    
                                                    <td class="p-4 font-medium text-gray-800">{{ $product->popularity }}</td>
                                                    
                                                    <td class="px-6 py-4 text-right" x-data="{ open: false }">
                                                        <button @click="open = !open" class="p-2 rounded-lg hover:bg-gray-200 transition cursor-pointer">
                                                            <i class="fas fa-ellipsis-v text-gray-600"></i>
                                                        </button>

                                                        <div x-show="open" @click.outside="open = false" x-transition class="absolute right-6 mt-2 mb-6 w-44 bg-white border border-gray-200 rounded-xl shadow-lg z-50">
                                                            
                                                            <a href="{{ route('dashboard.edit_product_details', $product->id) }}" class="w-full px-4 py-2 text-left text-sm hover:bg-gray-100 flex items-center gap-2">
                                                                <i class="fas fa-edit text-blue-600"></i>
                                                                Edit
                                                            </a>

                                                            <div class="border-t my-1"></div>

                                                            <button onclick="confirmDelete({{ $product->id }})" class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 flex items-center gap-2" >
                                                                <i class="fas fa-trash"></i>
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
                        @empty
                            <div class="text-center py-8 bg-white rounded-xl border border-gray-200">
                                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                <p class="text-gray-500 font-medium">No products found</p>
                                <p class="text-sm text-gray-400 mt-1">Add your first product to get started</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @else
                <!-- TABLE VIEW (paginated) -->
                <div x-show="@js($viewMode === 'table')" x-cloak>
                    <div class="w-full overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-card">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-50 text-gray-700 text-xs capitalize border-b border-gray-200">
                                <tr>
                                    <th class="p-4 text-center">
                                        <input type="checkbox" wire:model.live="selectAll" class="rounded border-gray-300"
                                        >
                                    </th>
                                    <th class="p-4 text-left font-medium">Image</th>
                                    <th class="p-4 text-left font-medium">Product Name</th>
                                    <th class="p-4 text-left font-medium">Category</th>
                                    <!-- <th class="p-4 text-center font-medium">Quantity</th> -->
                                    <th class="p-4 text-left font-medium">Cost Price</th>
                                    <th class="p-4 text-left font-medium">Selling Price</th>
                                    <th class="p-4 text-left font-medium">Profit</th>
                                    <th class="p-4 text-left font-medium">Status</th>
                                    <th class="p-4 text-left font-medium">Popularity</th>
                                    <th class="p-4 text-center font-medium">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="text-gray-600 text-sm divide-y divide-gray-100">
                                @forelse ($getallproductdetails as $product)
                                    <tr class="hover:bg-blue-50 transition-colors duration-150">
                                        <td class="p-4 text-center">
                                            <input type="checkbox" wire:model.live="selectedProducts" value="{{ $product->id }}" class="rounded border-gray-300">
                                        </td>
                                        <td class="p-4">
                                            <img src="{{ asset('storage/' . ($product->image ?? '')) }}" alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded-lg border border-gray-200">
                                        </td>
                                        <td class="p-4 font-medium text-gray-800">{{ $product->name }}</td>
                                        <td class="p-4">{{ $product->category ?? 'Uncategorized' }}</td>
                                        <!-- <td class="p-4 text-center">
                                            <span class="{{ $product->quantity > 5 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-2 py-1 rounded-full text-xs font-medium">
                                                {{ $product->quantity }}
                                            </span>
                                        </td> -->
                                        <td class="p-4">{{ auth()->user()->currency }}{{ number_format($product->cost_price ?? 0, 2) }}</td>
                                        <td class="p-4">{{ auth()->user()->currency }}{{ number_format($product->price ?? 0, 2) }}</td>
                                        <td class="p-4 text-green-600 font-medium">{{ auth()->user()->currency }}{{ number_format(($product->price ?? 0) - ($product->cost_price ?? 0), 2) }}</td>
                                        <td class="p-4">
                                            <span class="{{ $product->status == 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-2 py-1 rounded-full text-xs font-medium">
                                                {{ ucfirst($product->status) }}
                                            </span>
                                        </td>

                                        <td class="p-4 font-medium text-gray-800">{{ $product->popularity }}</td>
                                        
                                        <td class="px-6 py-4 text-right" x-data="{ open: false }">
                                            <button @click="open = !open" class="p-2 rounded-lg hover:bg-gray-200 transition cursor-pointer">
                                                <i class="fas fa-ellipsis-v text-gray-600"></i>
                                            </button>

                                            <div x-show="open" @click.outside="open = false" x-transition class="absolute right-6 mt-2 mb-6 w-44 bg-white border border-gray-200 rounded-xl shadow-lg z-50">
                                                
                                                <a href="{{ route('dashboard.edit_product_details', $product->id) }}" class="w-full px-4 py-2 text-left text-sm hover:bg-gray-100 flex items-center gap-2">
                                                    <i class="fas fa-edit text-blue-600"></i>
                                                    Edit
                                                </a>

                                                <div class="border-t my-1"></div>

                                                <button onclick="confirmDelete({{ $product->id }})" class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 flex items-center gap-2" >
                                                    <i class="fas fa-trash"></i>
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                
                                @empty
                                    <tr>
                                        <td colspan="9" class="p-8 text-center">
                                            <div class="flex flex-col items-center justify-center text-gray-400">
                                                <i class="fas fa-inbox text-4xl mb-3"></i>
                                                <p class="font-medium">No products found</p>
                                                <p class="text-sm mt-1">Add your first product to get started</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            Showing {{ $getallproductdetails->firstItem() ?? 0 }} to {{ $getallproductdetails->lastItem() ?? 0 }} of {{ $getallproductdetails->total() ?? 0 }} products
                        </div>

                        <div>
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
