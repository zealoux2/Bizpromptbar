<!DOCTYPE html>
<html lang="en">
<head>
    
    @include('partials.head')

    
<style>
            
    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f5f9;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Animations */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .stats-card {
        animation: slideIn 0.5s ease-out forwards;
    }
    
    /* Hover effects */
    .hover-lift {
        transition: transform 0.2s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-2px);
    }
</style>

</head>
<body class="min-h-screen bg-[#F7F7F7] flex flex-col" style="font-family: 'Afacad', sans-serif;"  x-data="{sidebarOpen: false,  activeMenu: 'dashboard'}">
    
    
    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition-opacity ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-40 lg:hidden"
         @click="sidebarOpen = false">
    </div>

    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 z-50 w-64 h-screen transition-transform -translate-x-full lg:translate-x-0 bg-white border-r border-gray-100 bg-white"
           :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }">

        <div class="h-20 flex items-center px-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-white text-xl font-bold" 
                        style="background: linear-gradient(145deg, var(--mainColor), var(--secColor));">
                    <i class="fas fa-cube"></i>
                </div>
                <div>
                    <span class="text-xl font-bold text-gray-900">Admin</span>
                    <span class="text-sm font-light text-gray-400" style="color: var(--mainColor);">Hub</span>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="p-4 mt-4 space-y-3 min-h-screen overflow-y-auto">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Menu</p>
            
            <div class="space-y-3 px-2">
                <a href="/super-admin/dashboard" @click="activeMenu = 'dashboard'" 
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 group"
                :class="activeMenu === 'dashboard' ? 'text-white' : 'text-gray-600 hover:bg-gray-50'"
                :style="activeMenu === 'dashboard' ? 'background: linear-gradient(145deg, var(--mainColor), var(--secColor));' : ''">
                    <i class="fas fa-chart-pie w-5 text-lg" :class="activeMenu === 'dashboard' ? 'text-white' : ''" style="color: activeMenu === 'dashboard' ? 'white' : 'var(--mainColor);'"></i>
                    <span class="font-medium">Dashboard</span>
                    <span class="ml-auto bg-white/20 text-white text-xs px-2 py-1 rounded-full" x-show="activeMenu === 'dashboard'">5</span>
                </a>
                
                <a href="/super-admin/product-templates" @click="activeMenu = 'product-templates'"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 group"
                :class="activeMenu === 'product-templates' ? 'text-white' : 'text-gray-600 hover:bg-gray-50'"
                :style="activeMenu === 'product-templates' ? 'background: linear-gradient(145deg, var(--mainColor), var(--secColor));' : ''">
                    <i class="fas fa-layer-group w-5 text-lg" :class="activeMenu === 'product-templates' ? 'text-white' : ''" style="color: activeMenu === 'product-templates' ? 'white' : 'var(--secColor);'"></i>
                    <span class="font-medium">Product Templates</span>
                </a>
                
                <a href="/super-admin/product-template-categories" @click.prevent="activeMenu = 'categories'"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 group"
                :class="activeMenu === 'categories' ? 'text-white' : 'text-gray-600 hover:bg-gray-50'"
                :style="activeMenu === 'categories' ? 'background: linear-gradient(145deg, var(--mainColor), var(--secColor));' : ''">
                    <i class="fas fa-tags w-5 text-lg" :class="activeMenu === 'categories' ? 'text-white' : ''" style="color: activeMenu === 'categories' ? 'white' : 'var(--mainColor);'"></i>
                    <span class="font-medium">Categories</span>
                </a>
                
                <a href="#" @click.prevent="activeMenu = 'products'"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 group"
                :class="activeMenu === 'products' ? 'text-white' : 'text-gray-600 hover:bg-gray-50'"
                :style="activeMenu === 'products' ? 'background: linear-gradient(145deg, var(--mainColor), var(--secColor));' : ''">
                    <i class="fas fa-box w-5 text-lg" :class="activeMenu === 'products' ? 'text-white' : ''" style="color: activeMenu === 'products' ? 'white' : 'var(--secColor);'"></i>
                    <span class="font-medium">Products</span>
                    <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">3</span>
                </a>
                
                <a href="#" @click.prevent="activeMenu = 'users'"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 group"
                :class="activeMenu === 'users' ? 'text-white' : 'text-gray-600 hover:bg-gray-50'"
                :style="activeMenu === 'users' ? 'background: linear-gradient(145deg, var(--mainColor), var(--secColor));' : ''">
                    <i class="fas fa-users w-5 text-lg" :class="activeMenu === 'users' ? 'text-white' : ''" style="color: activeMenu === 'users' ? 'white' : 'var(--mainColor);'"></i>
                    <span class="font-medium">Users</span>
                </a>
            </div>

            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 mt-8 mb-4">Analytics</p>
            
            <a href="#" @click.prevent="activeMenu = 'analytics'"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 group"
               :class="activeMenu === 'analytics' ? 'text-white' : 'text-gray-600 hover:bg-gray-50'"
               :style="activeMenu === 'analytics' ? 'background: linear-gradient(145deg, var(--mainColor), var(--secColor));' : ''">
                <i class="fas fa-chart-line w-5 text-lg" :class="activeMenu === 'analytics' ? 'text-white' : ''" style="color: activeMenu === 'analytics' ? 'white' : 'var(--secColor);'"></i>
                <span class="font-medium">Reports</span>
            </a>
            
            <a href="#" @click.prevent="activeMenu = 'settings'"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 group"
               :class="activeMenu === 'settings' ? 'text-white' : 'text-gray-600 hover:bg-gray-50'"
               :style="activeMenu === 'settings' ? 'background: linear-gradient(145deg, var(--mainColor), var(--secColor));' : ''">
                <i class="fas fa-cog w-5 text-lg" :class="activeMenu === 'settings' ? 'text-white' : ''" style="color: activeMenu === 'settings' ? 'white' : 'var(--mainColor);'"></i>
                <span class="font-medium">Settings</span>
            </a>
        </nav>

        
        <!-- User Profile -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-100 bg-white">
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 transition-all duration-200 cursor-pointer">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                    <span class="text-gray-600 font-medium">A</span>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">Admin User</p>
                    <p class="text-xs text-gray-500">admin@example.com</p>
                </div>
                <form method="POST" action="{{ route('superadmin.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>


    {{ $slot }}

    
</body>
</html>