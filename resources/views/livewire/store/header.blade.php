
<header class="bg-white text-[var(--mainColor)] sticky top-0 z-10">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            @if($bar->logo)
                <img src="{{ asset('storage/' . $bar->logo) }}" alt="Bar Logo" class="h-16 w-16 rounded-full object-cover">
            @else
                <i class="fas fa-wine-glass-alt text-2xl"></i>
            @endif
            <h1 class="text-2xl font-bold">{{ $bar->name }}</h1>
        </div>
        
        <!-- Alpine Root -->
        <div x-data="{ opennav: false }" class="relative">

            <!-- Top Navbar -->
            <div class="flex items-center justify-between bg-white">

                <!-- Menu Button -->
                <button 
                    @click="opennav = true"
                >
                    <img src="/images/icons/dashboard.png" alt="Menu Icon" class="w-12 h-12">
                </button>
            </div>


            <div 
                x-show="opennav"  x-cloak
                x-transition.opacity
                @click="opennav = false"
                class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40"
            ></div>


            <div 
                x-show="opennav"  x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                class="fixed bottom-0 top-0 left-0 right-0 z-50 flex justify-center items-center"
            >
                <div class="w-[95%] md:w-[50%] mb-6 bg-white rounded-lg shadow-2xl p-6 space-y-6">

                    <!-- Header -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            @if($bar->logo)
                                <img src="{{ asset('storage/' . $bar->logo) }}" alt="Bar Logo" class="h-16 w-16 rounded-full object-cover">
                            @else
                                <i class="fas fa-wine-glass-alt text-2xl"></i>
                            @endif
                            <h1 class="text-2xl font-bold">{{ $bar->name }}</h1>
                        </div>

                        <button @click="opennav = false"
                            class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 hover:bg-slate-200 transition">
                            ✕
                        </button>
                    </div>

                    <!-- Navigation Links -->
                    <div class="space-y-4">

                        <!-- Dashboard -->
                        <a href="/visit/{{ $token }}"
                        class="flex items-center space-x-4 p-3 rounded-xl hover:bg-slate-100 transition">
                            <img src="/images/icons/drink-menu.png" alt="Drink Menu Icon" class="w-8 h-8 object-contain">
                            <span class="font-medium text-slate-700">Drink Menu</span>
                        </a>


                        <!-- Current Order -->
                        <a href="/visit/{{ $token }}/your-order"
                        class="flex items-center space-x-4 p-3 rounded-xl hover:bg-slate-100 transition">
                            <img src="/images/icons/beers.png" alt="Drink Menu Icon" class="w-8 h-8 object-contain">
                            <span class="font-medium text-slate-700">Current Order</span>
                        </a>

                        <!-- Previous Orders -->
                        <a href="#"
                        class="flex items-center space-x-4 p-3 rounded-xl hover:bg-slate-100 transition">
                            <span class="bg-purple-100 text-purple-600 p-2 rounded-lg">
                                📦
                            </span>
                            <span class="font-medium text-slate-700">Previous Orders</span>
                        </a>

                        <!-- Bonus -->
                        <a href="#"
                        class="flex items-center space-x-4 p-3 rounded-xl hover:bg-slate-100 transition">
                            <span class="bg-yellow-100 text-yellow-600 p-2 rounded-lg">
                                🎁
                            </span>
                            <span class="font-medium text-slate-700">Bonus</span>
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </div>
</header>