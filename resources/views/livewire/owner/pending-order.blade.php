<div>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-8">
        <div class="flex items-center gap-3">
            <div class="p-3 rounded-lg" style="background-color: var(--mainColor);">
                <i class="fas fa-clipboard-list text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold text-gray-900 tracking-tight">Pending Order Records</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">View all pending orders from customers</p>
            </div>
        </div>

        <div class="flex items-center">
            <button type="button" 
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-md transition-colors"
                    style="background-color: var(--mainColor);"
                    @click="openModal = true">
                <i class="fa-solid fa-plus mr-2"></i>
                Add Item
            </button>
        </div>
    </div>

    <div class="" x-data="{
        filters: {
            status: 'all',
            search: ''
        },
        viewMode: 'grid',
        expandedOrders: [],
        
        toggleOrder(orderId) {
            if (this.expandedOrders.includes(orderId)) {
                this.expandedOrders = this.expandedOrders.filter(id => id !== orderId);
            } else {
                this.expandedOrders.push(orderId);
            }
        },
        
        getStatusColor(status) {
            const colors = {
                'pending': 'bg-amber-100 text-amber-800 border-amber-200',
                'processing': 'bg-blue-100 text-blue-800 border-blue-200',
                'completed': 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'cancelled': 'bg-rose-100 text-rose-800 border-rose-200'
            };
            return colors[status.toLowerCase()] || 'bg-gray-100 text-gray-800 border-gray-200';
        }
    }">
        
        <!-- Toolbar -->
        <div class="mb-8 bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-base font-semibold text-gray-900">Orders Dashboard</h1>
                    <p class="text-sm text-gray-500 mt-1">Manage and track customer orders</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <div class="relative flex-1 md:w-64">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input x-model="filters.search" type="search" 
                               class="pl-9 pr-4 py-2 w-full text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                               placeholder="Search orders...">
                    </div>
                    
                    <!-- Status Filter -->
                    <select x-model="filters.status" 
                            class="px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="all">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    
                    <!-- View Toggle -->
                    <div class="flex border border-gray-300 rounded-md overflow-hidden">
                        <button @click="viewMode = 'grid'" 
                                :class="viewMode === 'grid' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50'"
                                class="px-3 py-2 text-sm transition-colors">
                            <i class="fas fa-grid-2"></i>
                        </button>
                        <div class="w-px h-5 bg-gray-300 my-auto"></div>
                        <button @click="viewMode = 'list'" 
                                :class="viewMode === 'list' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50'"
                                class="px-3 py-2 text-sm transition-colors">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Container -->
        <template x-if="viewMode === 'grid'">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($orders as $order)
                    <div x-data="{ openModal: false }" @keydown.escape.window="openModal = false" class="relative">
                        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden transition-all duration-200 hover:border-gray-300">
                            <div class="p-5 border-b border-gray-100">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <span class="text-sm font-medium text-gray-900">
                                            #{{ $order->order_number }}
                                        </span>
                                    </div>
                                    
                                    <div class="text-xs text-gray-500">
                                        {{ $order->created_at->diffForHumans() }}
                                    </div>
                                </div>

                                @if($order->table_id)
                                    <div class="flex items-center gap-2 text-sm text-gray-700 bg-gray-50 rounded-md px-3 py-2 mb-4">
                                        <i class="fas fa-chair text-gray-500 text-xs"></i>
                                        <span>{{ $order->table->label ?? 'N/A' }}</span>
                                    </div>
                                @endif

                                <div class="space-y-3">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-gray-500">Assigned Staff:</span>
                                        <span class="font-medium text-gray-900">{{ $order->staff->name ?? 'N/A' }}</span>
                                    </div>

                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-gray-500">Status:</span>
                                        <span :class="getStatusColor('{{ $order->status }}')"
                                              class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-gray-500">{{ $order->items->count() }} items</span>
                                        <span class="text-base font-semibold text-gray-900">
                                            {{ Auth::user()->currency }}{{ number_format($order->items->sum(fn($i) => $i->quantity * $i->price), 2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 bg-gray-50 border-t border-gray-100">
                                <button @click="openModal = true" 
                                        class="w-full inline-flex justify-center items-center px-4 py-2 text-sm font-medium text-white rounded-md transition-colors"
                                        style="background-color: var(--mainColor);">
                                    View Order
                                </button>
                            </div>
                        </div>

                        <!-- Modal -->
                        <div x-show="openModal" x-cloak
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="fixed inset-0 flex items-center justify-center z-50 p-4">

                             <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" @click="openModal = false"></div>
                             
                            <div class="relative bg-white w-full max-w-2xl rounded-lg shadow transform transition-all duration-300 scale-100"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-200"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95">
                                <!-- Modal Header -->
                                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                                    <h3 class="text-base font-semibold text-gray-900">
                                        Order #{{ $order->order_number }}
                                    </h3>
                                    <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>

                                <!-- Modal Body -->
                                <div class="p-6 max-h-[60vh] overflow-y-auto space-y-3">
                                    @foreach($order->items as $item)
                                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-md">
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900">
                                                    {{ $item->product->name }}
                                                </h4>
                                                <p class="text-xs text-gray-500">
                                                    Qty: {{ $item->quantity }}
                                                </p>
                                            </div>
                                            <span class="text-sm font-semibold text-gray-900">
                                                {{ Auth::user()->currency }}{{ number_format($item->price, 2) }}
                                            </span>
                                        </div>
                                    @endforeach

                                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                        <span class="text-sm font-semibold text-gray-900">Total</span>
                                        <span class="text-lg font-bold" style="color: var(--mainColor);">
                                            {{ Auth::user()->currency }}{{ number_format($order->items->sum(fn($i) => $i->quantity * $i->price), 2) }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Modal Footer -->
                                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                                    <button @click="openModal = false" 
                                            class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </template>

        <!-- List View -->
        <template x-if="viewMode === 'list'">
            <div x-data="{ activeModal: null }" class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
                        <thead class="bg-gray-50">
                            <tr class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="px-6 py-3 text-left">Order Details</th>
                                <th class="px-6 py-3 text-left">Table</th>
                                <th class="px-6 py-3 text-left">Items</th>
                                <th class="px-6 py-3 text-left">Total</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($orders as $order)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">#{{ $order->order_number }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($order->table_id != null)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs bg-blue-50 text-blue-700">
                                                <i class="fas fa-chair text-xs"></i>
                                                {{ $order->table->label ?? 'N/A' }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $order->items->count() }} items</td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm font-semibold text-gray-900">
                                            {{ Auth::user()->currency }}{{ number_format($order->items->sum(fn($i) => $i->quantity * $i->price), 2) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span :class="getStatusColor('{{ $order->status }}')" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button @click="activeModal = {{ $order->id }}" class="w-full inline-flex justify-center items-center py-2 text-sm font-medium text-[var(--mainColor);] border border-[var(--mainColor)]; rounded-md transition-colors">
                                            View Order
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Modals -->
                @foreach($orders as $order)
                    <div x-show="activeModal === {{ $order->id }}" x-cloak
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="fixed inset-0 flex items-center justify-center z-50 p-4">

                        <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" @click="activeModal = null"></div>

                        <div class="relative bg-white w-full max-w-2xl rounded-lg shadow transform transition-all duration-300 scale-100">
                            <!-- Modal Header -->
                            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                                <h3 class="text-base font-semibold text-gray-900">Order #{{ $order->order_number }}</h3>
                                <button @click="activeModal = null" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <!-- Modal Body -->
                            <div class="p-6 max-h-[60vh] overflow-y-auto space-y-3">
                                @foreach($order->items as $item)
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-md">
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">{{ $item->product->name }}</h4>
                                            <p class="text-xs text-gray-500">Qty: {{ $item->quantity }}</p>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-900">
                                            {{ Auth::user()->currency }}{{ number_format($item->price, 2) }}
                                        </span>
                                    </div>
                                @endforeach

                                <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                    <span class="text-sm font-semibold text-gray-900">Total</span>
                                    <span class="text-lg font-bold" style="color: var(--mainColor);">
                                        {{ Auth::user()->currency }}{{ number_format($order->items->sum(fn($i) => $i->quantity * $i->price), 2) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Modal Footer -->
                            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                                <button @click="activeModal = null" class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </template>

        <!-- Empty State -->
        @if(count($orders) === 0)
        <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-clipboard-list text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-base font-semibold text-gray-900 mb-1">No orders found</h3>
            <p class="text-sm text-gray-500 max-w-md">When orders are placed, they will appear here. Start accepting orders to see them in your dashboard.</p>
        </div>
        @endif
    </div>

    <!-- Alpine.js Component -->
    <script>
        function orderDashboard() {
            return {
                filters: {
                    status: 'all',
                    search: ''
                },
                viewMode: 'grid',
                expandedOrders: [],
                
                toggleOrder(orderId) {
                    if (this.expandedOrders.includes(orderId)) {
                        this.expandedOrders = this.expandedOrders.filter(id => id !== orderId);
                    } else {
                        this.expandedOrders.push(orderId);
                    }
                },
                
                getStatusColor(status) {
                    const colors = {
                        'pending': 'bg-amber-100 text-amber-800 border-amber-200',
                        'processing': 'bg-blue-100 text-blue-800 border-blue-200',
                        'completed': 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        'cancelled': 'bg-rose-100 text-rose-800 border-rose-200'
                    };
                    return colors[status.toLowerCase()] || 'bg-gray-100 text-gray-800 border-gray-200';
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</div>