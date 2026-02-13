<div x-data="{ tab: 'all' }" class="p-3 md:p-6 space-y-6 ">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg p-5 shadow">
            <p class="text-sm text-gray-500">Orders Today</p>
            <h2 class="text-2xl font-bold text-gray-900">
                {{ $todayOrdersCount }}
            </h2>
        </div>

        <div class="bg-white rounded-lg p-5 shadow">
            <p class="text-sm text-gray-500">Revenue Today</p>
            <h2 class="text-2xl font-bold text-orange-600">
                {{ auth('staff')->user()->currency }}{{ number_format($todayRevenue, 2) }}
            </h2>
        </div>

        <div class="bg-white rounded-lg p-5 shadow">
            <p class="text-sm text-gray-500">Assigned Orders</p>
            <h2 class="text-2xl font-bold text-emerald-600">
                {{ $orders->where('staff_id', auth('staff')->id())->count() }}
            </h2>
        </div>

        <div class="bg-white rounded-lg p-5 shadow">
            <p class="text-sm text-gray-500">Pending Orders</p>
            <h2 class="text-2xl font-bold text-orange-500">
                {{ $orders->where('status', 'pending')->count() }}
            </h2>
        </div>
    </div>

    <div class="" x-data="{
        filters: {
            status: 'all',
            search: ''
        },
        viewMode: 'grid',}"
    >
        
        

        <div x-data="{ tab: 'accepted-orders' }" class="">

            <div class="flex bg-gray-100 p-1 rounded-lg">
                <button 
                    @click="tab = 'accepted-orders'" 
                    :class="
                        tab === 'accepted-orders'
                        ? 'bg-white shadow text-emerald-600'
                        : {{ $orders->where('status','accepted')->count() }} > 0
                            ? 'text-orange-600'
                            : 'text-gray-600'
                    "
                    class="flex-1 flex items-center justify-center gap-2 py-4 sm:text-sm text-xs font-semibold rounded-lg transition-all"
                >

                    <i class="fa-solid fa-check text-sm"></i>

                    <span>Accepted Orders</span>

                    <span 
                        class="md:ml-1 px-2 py-0.5 text-xs font-bold rounded-full"
                        :class="
                            tab === 'accepted-orders'
                            ? 'bg-emerald-100 text-emerald-600'
                            : {{ $orders->where('status','accepted')->count() }} > 0
                                ? 'bg-orange-100 text-orange-600'
                                : 'bg-gray-200 text-gray-700'
                        "
                    >
                        {{ $orders->where('status','accepted')->count() }}
                    </span>

                </button>


                <button 
                    @click="tab = 'pending-orders'" 
                    :class="
                        tab === 'pending-orders'
                        ? 'bg-white shadow text-emerald-600'
                        : {{ $orders->where('status','pending')->count() }} > 0
                            ? 'text-orange-600'
                            : 'text-gray-600'
                    "
                    class="flex-1 flex items-center justify-center gap-2 py-4 md:text-sm text-xs font-semibold rounded-lg transition-all"
                >

                    <i class="fa-solid fa-clock text-sm"></i>

                    <span>Pending Orders</span>

                    <span 
                        class="md:ml-1 px-2 py-0.5 text-xs font-bold rounded-full"
                        :class="
                            tab === 'pending-orders'
                            ? 'bg-emerald-100 text-emerald-600'
                            : {{ $orders->where('status','pending')->count() }} > 0
                                ? 'bg-orange-100 text-orange-600'
                                : 'bg-gray-200 text-gray-700'
                        "
                    >
                        {{ $orders->where('status','pending')->count() }}
                    </span>

                </button>


            </div>

            <div class="mt-6">

                <div x-show="tab === 'accepted-orders'" x-transition class="md:px-4 px-2">

                    <div class="mb-8 bg-white rounded-lg p-4 md:p-6 border border-[var(--mainColor)] border-b-4">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <h1 class="md:text-2xl text-xl font-bold text-gray-900">Accepted Orders Dashboard</h1>
                                <p class="text-gray-600 text-sm mt-1">Manage and track customer accepted orders</p>
                            </div>
                            
                            <div class="flex items-center justify-between gap-4">
                                
                                <!-- View Toggle -->
                                <div class="flex bg-gray-100 p-1 rounded-lg">
                                    <button @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-white shadow-sm' : 'text-gray-600'" class="p-2 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                        </svg>
                                    </button>
                                    <button @click="viewMode = 'list'" :class="viewMode === 'list' ? 'bg-white shadow-sm' : 'text-gray-600'" class="p-2 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Orders Container -->
                    <template x-if="viewMode === 'grid'">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($orders->where('status', 'accepted') as $order)
                                <div x-data="{ openModal: false }" @keydown.escape.window="openModal = false" class="relative">
                                    <div
                                        class="bg-white rounded-lg overflow-hidden transition-all duration-300 border border-gray-400"
                                    >
                                        <div class="p-4 border-b border-gray-100">
                                            <div class="flex justify-between items-start mb-4">
                                                <div>
                                                    <span class="font-semibold text-gray-700">
                                                        #{{ $order->order_number }}
                                                    </span>
                                                </div>
                                                
                                                <div class="text-sm text-gray-600">
                                                    <span>{{ $order->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>

                                            @if($order->table_id)
                                                <div class="flex items-center justify-center gap-2 text-sm font-bold text-gray-700 bg-gray-50 rounded-lg p-3">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                                    </svg>
                                                    <span>{{ $order->table->label ?? 'N/A' }}</span>
                                                </div>
                                            @endif

                                            <div class="flex items-center justify-between mt-4">
                                                <div class="text-sm text-gray-600">
                                                    Assigned Staff: 
                                                </div>

                                                <div class="font-bold text-gray-900">
                                                    {{ $order->staff->name ?? 'N/A' }}
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between mt-4">
                                                <div class="text-sm text-gray-600">
                                                    Status: 
                                                </div>

                                                <span
                                                    :class="getStatusColor('{{ $order->status }}')"
                                                    class="px-3 py-0.5 rounded-full text-xs font-medium border"
                                                >
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </div>

                                            <div class="flex items-center justify-between mt-4">
                                                <div class="text-sm text-gray-600">
                                                    {{ $order->items->count() }} items
                                                </div>

                                                <div class="font-bold text-gray-900">
                                                    {{ $currency }}{{ number_format($order->items->sum(fn($i) => $i->quantity * $i->price), 2) }}
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <div class="p-4 bg-gray-50 border-t border-gray-100">
                                            @if($order->status === 'pending') 
                                                <button @click="openModal = true" class="w-full btn-primary" >
                                                    View Order
                                                </button>
                                            @else
                                                <button wire:click="completeOrder({{ $order->id }})" class="w-full btn-secondary" >
                                                    Complete Order
                                                </button>
                                            @endif
                                        </div>
                                    </div>

                                    <div x-show="openModal" x-transition.opacity class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm" @click="openModal = false"></div>

                                    <div x-show="openModal" x-transition class="fixed inset-0 z-50 flex items-end sm:items-center justify-center px-4">
                                        <div
                                            @click.stop
                                            class="w-full max-w-lg bg-white rounded-t-2xl sm:rounded-lg shadow-xl overflow-hidden"
                                        >
                                            <div class="flex items-center justify-between px-5 py-4 border-b">
                                                <h3 class="text-lg font-bold text-gray-900">
                                                    Order #{{ $order->order_number }}
                                                </h3>
                                                <button
                                                    @click="openModal = false"
                                                    class="text-red-400 hover:text-red-600 text-xl"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                            <div class="p-4 max-h-[60vh] overflow-y-auto space-y-3">
                                                @foreach($order->items as $item)
                                                    <div
                                                        class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"
                                                    >
                                                        <div>
                                                            <h4 class="font-semibold text-gray-900">
                                                                {{ $item->product->name }}
                                                            </h4>
                                                            <p class="text-sm text-gray-500">
                                                                Qty: {{ $item->quantity }}
                                                            </p>
                                                        </div>

                                                        <div>
                                                            <p class="font-bold text-gray-900">
                                                                {{ $currency }}{{ number_format($item->price, 2) }}
                                                            </p>
                                                            <p class="text-sm text-gray-500">
                                                                {{ $currency }}{{ number_format($item->quantity * $item->price, 2) }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endforeach

                                                <div class="flex justify-between items-center pt-4 border-t">
                                                    <span class="font-semibold text-gray-900">Total</span>
                                                    <span class="text-xl font-extrabold text-emerald-600">
                                                        {{ $currency }}{{ number_format($order->items->sum(fn($i) => $i->quantity * $i->price), 2) }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="p-4 border-t bg-gray-50">
                                                @if($order->status === 'pending')
                                                    <button wire:click="acceptOrder({{ $order->id }})" wire:loading.attr="disabled" wire:target="acceptOrder({{ $order->id }})" class="btn-secondary w-full disabled:opacity-50 disabled:cursor-not-allowed">
                                                        <span wire:loading.remove wire:target="acceptOrder({{ $order->id }})">Accept Order</span>
                                                        <span wire:loading wire:target="acceptOrder({{ $order->id }})">Processing...</span>
                                                    </button>
                                                @else
                                                    <span class="text-sm text-gray-500 text-center">Assigned</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </template>


                    <!-- List View -->
                    <template x-if="viewMode === 'list'">
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-nowrap">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Order Details</th>
                                            @if($orders->first() && $orders->first()->table_id != null)
                                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Table</th>
                                            @endif
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Assigned Staff</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Items</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($orders->where('status', 'accepted') as $order)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4">
                                                <div>
                                                    <div class="font-semibold text-gray-900">#{{ $order->order_number }}</div>
                                                    <div class="text-sm text-gray-500">{{ $order->created_at->diffForHumans() }}</div>
                                                </div>
                                            </td>
                                            @if($order->table_id != null)
                                                <td class="px-6 py-4">
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-50 text-blue-700">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                                        </svg>
                                                        {{ $order->table->label ?? 'N/A' }}
                                                    </span>
                                                </td>
                                            @endif
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">{{ $order->staff->name ?? 'Unassigned' }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">{{ $order->items->count() }} items</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="font-semibold text-gray-900">
                                                    ${{ number_format($order->items->sum(function($item) { return $item->quantity * $item->price; }), 2) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span :class="getStatusColor('{{ $order->status }}')" class="px-3 py-1 rounded-full text-xs font-medium border">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex gap-2">
                                                    <button class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                        </svg>
                                                    </button>
                                                    <button class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>

                    
                    <!-- Empty State -->
                    @if(count($orders->where('status', 'accepted')) === 0)
                        <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">No orders found</h3>
                            <p class="text-gray-600 max-w-md">When orders are placed, they will appear here. Start accepting orders to see them in your dashboard.</p>
                        </div>
                    @endif

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>
                </div>

                <div x-show="tab === 'pending-orders'" x-transition class="md:px-4 px-2">
                    
                    <div class="mb-8 bg-white rounded-lg p-4 md:p-6 border border-[var(--mainColor)] border-b-4">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <h1 class="md:text-2xl text-xl font-bold text-gray-900">Pending Orders Dashboard</h1>
                                <p class="text-gray-600 text-sm mt-1">Manage and track customer pending orders</p>
                            </div>
                            
                            <div class="flex items-center justify-between gap-4">
                                
                                <!-- View Toggle -->
                                <div class="flex bg-gray-100 p-1 rounded-lg">
                                    <button @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-white shadow-sm' : 'text-gray-600'" class="p-2 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                        </svg>
                                    </button>
                                    <button @click="viewMode = 'list'" :class="viewMode === 'list' ? 'bg-white shadow-sm' : 'text-gray-600'" class="p-2 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    <!-- Orders Container -->
                    <template x-if="viewMode === 'grid'">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($orders->where('status', 'pending') as $order)
                                <div x-data="{ openModal: false }" @keydown.escape.window="openModal = false" class="relative">
                                    <div
                                        class="bg-white rounded-lg overflow-hidden transition-all duration-300 border border-gray-400"
                                    >
                                        <div class="p-4 border-b border-gray-100">
                                            <div class="flex justify-between items-start mb-4">
                                                <div>
                                                    <span class="font-semibold text-gray-700">
                                                        #{{ $order->order_number }}
                                                    </span>
                                                </div>
                                                
                                                <div class="text-sm text-gray-600">
                                                    <span>{{ $order->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>

                                            @if($order->table_id)
                                                <div class="flex items-center justify-center gap-2 text-sm font-bold text-gray-700 bg-gray-50 rounded-lg p-3">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                                    </svg>
                                                    <span>{{ $order->table->label ?? 'N/A' }}</span>
                                                </div>
                                            @endif

                                            <div class="flex items-center justify-between mt-4">
                                                <div class="text-sm text-gray-600">
                                                    Assigned Staff: 
                                                </div>

                                                <div class="font-bold text-gray-900">
                                                    {{ $order->staff->name ?? 'N/A' }}
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between mt-4">
                                                <div class="text-sm text-gray-600">
                                                    Status: 
                                                </div>

                                                <span
                                                    :class="getStatusColor('{{ $order->status }}')"
                                                    class="px-3 py-0.5 rounded-full text-xs font-medium border"
                                                >
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </div>

                                            <div class="flex items-center justify-between mt-4">
                                                <div class="text-sm text-gray-600">
                                                    {{ $order->items->count() }} items
                                                </div>

                                                <div class="font-bold text-gray-900">
                                                    {{ $currency }}{{ number_format($order->items->sum(fn($i) => $i->quantity * $i->price), 2) }}
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <div class="p-4 bg-gray-50 border-t border-gray-100">
                                            @if($order->status === 'pending') 
                                                <button @click="openModal = true" class="w-full btn-primary" >
                                                    View Order
                                                </button>
                                            @else
                                                <button wire:click="completeOrder({{ $order->id }})" class="w-full btn-secondary" >
                                                    Complete Order
                                                </button>
                                            @endif
                                        </div>
                                    </div>

                                    <div x-show="openModal" x-transition.opacity class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm" @click="openModal = false"></div>

                                    <div x-show="openModal" x-transition class="fixed inset-0 z-50 flex items-end sm:items-center justify-center px-4">
                                        <div
                                            @click.stop
                                            class="w-full max-w-lg bg-white rounded-t-2xl sm:rounded-lg shadow-xl overflow-hidden"
                                        >
                                            <div class="flex items-center justify-between px-5 py-4 border-b">
                                                <h3 class="text-lg font-bold text-gray-900">
                                                    Order #{{ $order->order_number }}
                                                </h3>
                                                <button
                                                    @click="openModal = false"
                                                    class="text-red-400 hover:text-red-600 text-xl"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                            <div class="p-4 max-h-[60vh] overflow-y-auto space-y-3">
                                                @foreach($order->items as $item)
                                                    <div
                                                        class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"
                                                    >
                                                        <div>
                                                            <h4 class="font-semibold text-gray-900">
                                                                {{ $item->product->name }}
                                                            </h4>
                                                            <p class="text-sm text-gray-500">
                                                                Qty: {{ $item->quantity }}
                                                            </p>
                                                        </div>

                                                        <div>
                                                            <p class="font-bold text-gray-900">
                                                                {{ $currency }}{{ number_format($item->price, 2) }}
                                                            </p>
                                                            <p class="text-sm text-gray-500">
                                                                {{ $currency }}{{ number_format($item->quantity * $item->price, 2) }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endforeach

                                                <div class="flex justify-between items-center pt-4 border-t">
                                                    <span class="font-semibold text-gray-900">Total</span>
                                                    <span class="text-xl font-extrabold text-emerald-600">
                                                        {{ $currency }}{{ number_format($order->items->sum(fn($i) => $i->quantity * $i->price), 2) }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="p-4 border-t bg-gray-50">
                                                @if($order->status === 'pending')
                                                    <button wire:click="acceptOrder({{ $order->id }})" wire:loading.attr="disabled" wire:target="acceptOrder({{ $order->id }})" class="btn-secondary w-full disabled:opacity-50 disabled:cursor-not-allowed">
                                                        <span wire:loading.remove wire:target="acceptOrder({{ $order->id }})">Accept Order</span>
                                                        <span wire:loading wire:target="acceptOrder({{ $order->id }})">Processing...</span>
                                                    </button>
                                                @else
                                                    <span class="text-sm text-gray-500 text-center">Assigned</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </template>


                    <!-- List View -->
                    <template x-if="viewMode === 'list'">
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-nowrap">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Order Details</th>
                                            @if($orders->first() && $orders->first()->table_id != null)
                                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Table</th>
                                            @endif
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Assigned Staff</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Items</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($orders->where('status', 'pending') as $order)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4">
                                                <div>
                                                    <div class="font-semibold text-gray-900">#{{ $order->order_number }}</div>
                                                    <div class="text-sm text-gray-500">{{ $order->created_at->diffForHumans() }}</div>
                                                </div>
                                            </td>
                                            @if($order->table_id != null)
                                                <td class="px-6 py-4">
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-50 text-blue-700">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                                        </svg>
                                                        {{ $order->table->label ?? 'N/A' }}
                                                    </span>
                                                </td>
                                            @endif
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">{{ $order->staff->name ?? 'Unassigned' }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">{{ $order->items->count() }} items</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="font-semibold text-gray-900">
                                                    ${{ number_format($order->items->sum(function($item) { return $item->quantity * $item->price; }), 2) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span :class="getStatusColor('{{ $order->status }}')" class="px-3 py-1 rounded-full text-xs font-medium border">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex gap-2">
                                                    <button class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                        </svg>
                                                    </button>
                                                    <button class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>

                    
                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>
                    
                    <!-- Empty State -->
                    @if(count($orders) === 0)
                        <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">No orders found</h3>
                            <p class="text-gray-600 max-w-md">When orders are placed, they will appear here. Start accepting orders to see them in your dashboard.</p>
                        </div>
                    @endif
                </div>

            </div>

        </div>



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
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }
        [x-cloak] { display: none !important; }
    </style>
</div>
