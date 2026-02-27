
<!-- Top Navigation Bar -->
<header class="bg-white/90 backdrop-blur-xl sticky top-0 z-30 border-b border-gray-100">
    <div class="px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center justify-between">
            <!-- Left Section -->
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" 
                        class="lg:hidden w-10 h-10 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                    <i class="fas fa-bars text-gray-600"></i>
                </button>
                
                <!-- Breadcrumb -->
                <div class="hidden md:flex items-center gap-2 text-sm">
                    <a href="#" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-home"></i>
                    </a>
                    <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                    <span class="text-gray-600 font-medium">Dashboard</span>
                    <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                    <span class="text-gray-900 font-semibold">Overview</span>
                </div>
            </div>

            <!-- Right Section -->
            <div class="flex items-center gap-3">
                <!-- Search Bar -->
                <div class="hidden md:block relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" 
                            placeholder="Search anything..." 
                            class="w-80 pl-11 pr-4 py-2.5 rounded-lg bg-gray-100 border-0 focus:ring-2 focus:ring-opacity-50 transition-all text-sm"
                            style="focus:ring-color: var(--mainColor);">
                </div>

                <!-- Notifications -->
                <button class="relative w-10 h-10 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                    <i class="fas fa-bell text-gray-600"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 rounded-full" style="background-color: var(--mainColor);"></span>
                </button>

                <!-- Messages -->
                <button class="relative w-10 h-10 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                    <i class="fas fa-envelope text-gray-600"></i>
                    <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full text-[10px] flex items-center justify-center text-white" 
                            style="background: linear-gradient(145deg, var(--mainColor), var(--secColor));">3</span>
                </button>

                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" 
                            class="flex items-center gap-3 pl-3 pr-2 py-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                            <span class="text-sm font-medium text-gray-700">JD</span>
                        </div>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                            @click.away="open = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-2 z-50">
                        <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-user w-4" style="color: var(--mainColor);"></i>
                            Profile
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-cog w-4" style="color: var(--secColor);"></i>
                            Settings
                        </a>
                        <hr class="my-2 border-gray-100">
                        <form method="POST" action="{{ route('superadmin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                <i class="fas fa-sign-out-alt w-4"></i>
                                Logout
                            </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>