<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')


    </head>
<body class="min-h-screen">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3, .heading {
            font-family: 'Poppins', sans-serif;
        }

        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        .overlay {
            display: none;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
        }

        @media (max-width: 767px) {
            .mobile-sidebar {
                transform: translateX(-100%);
                position: fixed;
                height: 100vh;
                z-index: 50;
                top: 0;
                left: 0;
            }
            .mobile-sidebar.open {
                transform: translateX(0);
            }
            .overlay.active {
                display: block;
            }
        }

        /* Active link styles */
        .nav-link-active {
            background-color: rgba(var(--mainColor-rgb), 0.05);
            border-left: 3px solid var(--mainColor);
            color: var(--mainColor);
        }

        .nav-link-active img {
            filter: brightness(0) saturate(100%) invert(30%) sepia(95%) saturate(500%) hue-rotate(200deg);
        }
    </style>
    
    <div x-data="{ sidebarOpen: false }" class="flex flex-col min-h-screen">
        <header class="sticky top-0 z-30 bg-white md:ml-64 border-b border-gray-200">
            <div class="flex items-center justify-between px-4 py-3">
                <!-- Left section: Hamburger menu for mobile -->
                <div class="flex items-center md:hidden">
                    <button id="sidebarToggle" @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none mr-4">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Logo for mobile -->
                    <div class="flex items-center md:hidden">
                        <svg class="w-6 h-6" style="color: var(--mainColor);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span class="ml-2 font-bold" style="color: var(--mainColor);">Dashboard</span>
                    </div>
                </div>
                
                <!-- Center: Search bar -->
                <div class="hidden md:flex items-center w-1/3 max-w-md">
                    <div class="relative w-full">
                        <input 
                            type="text" 
                            placeholder="Search..." 
                            class="w-full pl-10 pr-4 py-2 rounded-md border border-gray-300 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-gray-800"
                        >
                        <div class="absolute left-3 top-2.5 text-gray-400">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Right section: User menu and dark mode toggle -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <button class="relative text-gray-600 hover:text-gray-900 focus:outline-none">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-2.5 bg-red-500 text-white rounded-full text-xs h-4 w-4 flex items-center justify-center">3</span>
                    </button>
                    
                    <!-- User profile dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center text-sm focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                                <span class="text-gray-600 font-medium">JD</span>
                            </div>
                            <span class="ml-2 hidden md:inline text-gray-700">John Doe</span>
                            <i class="fas fa-chevron-down ml-1 text-gray-500 text-xs"></i>
                        </button>
                        
                        <!-- Dropdown menu -->
                        <div x-show="open" @click.outside="open = false" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-gray-200 py-1 z-50">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Settings</a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Sign out</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex flex-1 overflow-hidden">
            <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-20 md:hidden"></div>
            
            <div :class="{ '-translate-x-full': !sidebarOpen }" 
                 id="sidebar" 
                 class="mobile-sidebar w-full md:w-64 px-4 py-6 bg-white border-r border-gray-200 flex flex-col sidebar-transition md:translate-x-0 md:fixed md:top-0 md:bottom-0 transition-transform duration-200 ease-in-out">
                
                <!-- Logo -->
                <div class="flex items-center px-4 mb-8">
                    <svg class="w-8 h-8" style="color: var(--mainColor);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span class="ml-2 text-xl font-bold" style="color: var(--mainColor);">Dashboard</span>
                </div>

                <!-- Sidebar Navigation -->
                <nav class="flex-1 overflow-y-auto text-sm space-y-1">

                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" 
                    wire:navigate
                    @class([
                        'flex items-center pl-3 py-2.5 rounded-md transition-all group',
                        'nav-link-active' => request()->routeIs('dashboard'),
                        'text-gray-700 hover:bg-gray-50' => !request()->routeIs('dashboard')
                    ])>
                        <img src="/images/icons/dashboard.png" alt="" class="size-5 opacity-70 group-hover:opacity-100">
                        <span class="ml-3 font-medium">Dashboard</span>
                    </a>

                    <!-- Bar Profile / Settings -->
                    <a href="{{ route('dashboard.websitepage') }}" 
                    wire:navigate
                    @class([
                        'flex items-center pl-3 py-2.5 rounded-md transition-all group',
                        'nav-link-active' => request()->routeIs('dashboard.websitepage'),
                        'text-gray-700 hover:bg-gray-50' => !request()->routeIs('dashboard.websitepage')
                    ])>
                        <img src="/images/icons/barsettings.png" alt="" class="size-5 opacity-70 group-hover:opacity-100">
                        <span class="ml-3 font-medium">Bar Profile / Settings</span>
                    </a>

                    <!-- Product Management -->
                    <a href="{{ route('dashboard.product-details') }}" 
                    wire:navigate
                    @class([
                        'flex items-center pl-3 py-2.5 rounded-md transition-all group',
                        'nav-link-active' => request()->routeIs('dashboard.product-details'),
                        'text-gray-700 hover:bg-gray-50' => !request()->routeIs('dashboard.product-details')
                    ])>
                        <img src="/images/icons/beers.png" alt="" class="size-5 opacity-70 group-hover:opacity-100">
                        <span class="ml-3 font-medium">Product Management</span>
                    </a>

                    <!-- Staff Management -->
                    <a href="{{ route('dashboard.staff-management') }}" 
                    wire:navigate
                    @class([
                        'flex items-center pl-3 py-2.5 rounded-md transition-all group',
                        'nav-link-active' => request()->routeIs('dashboard.staff-management'),
                        'text-gray-700 hover:bg-gray-50' => !request()->routeIs('dashboard.staff-management')
                    ])>
                        <img src="/images/icons/staffs.png" alt="" class="size-5 opacity-70 group-hover:opacity-100">
                        <span class="ml-3 font-medium">Staff Management</span>
                    </a>

                    <!-- QR Codes Dropdown -->
                    <aside x-data="{ open: {{ in_array(request()->route()->getName(), ['dashboard.staff_qrcode','dashboard.table_qrcode']) ? 'true':'false' }} }" class="rounded-md">
                        <button @click="open = !open"
                                @class([
                                    'flex items-center justify-between w-full pl-3 pr-3 py-2.5 rounded-md transition-all group',
                                    'nav-link-active' => request()->routeIs('dashboard.staff_qrcode') || request()->routeIs('dashboard.table_qrcode'),
                                    'text-gray-700 hover:bg-gray-50' => !(request()->routeIs('dashboard.staff_qrcode') || request()->routeIs('dashboard.table_qrcode'))
                                ])>
                            <div class="flex items-center">
                                <img src="/images/icons/qrcode.png" alt="" class="size-5 opacity-70 group-hover:opacity-100">
                                <span class="ml-3 font-medium">QR Codes</span>
                            </div>
                            <i class="fa-solid fa-angle-down transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-collapse class="mt-1 space-y-1 pl-4">
                            <a href="{{ route('dashboard.staff_qrcode') }}"
                            wire:navigate
                            @class([
                                'block px-3 py-2 rounded-md transition-all text-sm',
                                'nav-link-active' => request()->routeIs('dashboard.staff_qrcode'),
                                'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs('dashboard.staff_qrcode')
                            ])>Staff QR Codes</a>
                            <a href="{{ route('dashboard.table_qrcode') }}"
                            wire:navigate
                            @class([
                                'block px-3 py-2 rounded-md transition-all text-sm',
                                'nav-link-active' => request()->routeIs('dashboard.table_qrcode'),
                                'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs('dashboard.table_qrcode')
                            ])>Table QR Codes</a>
                        </div>
                    </aside>

                    <!-- Order Management Dropdown -->
                    <aside x-data="{ open: {{ in_array(request()->route()->getName(), ['dashboard.stock-record','dashboard.pending_order']) ? 'true':'false' }} }" class="rounded-md">
                        <button @click="open = !open"
                                @class([
                                    'flex items-center justify-between w-full pl-3 pr-3 py-2.5 rounded-md transition-all group',
                                    'nav-link-active' => request()->routeIs('dashboard.stock-record') || request()->routeIs('dashboard.pending_order'),
                                    'text-gray-700 hover:bg-gray-50' => !(request()->routeIs('dashboard.stock-record') || request()->routeIs('dashboard.pending_order'))
                                ])>
                            <div class="flex items-center">
                                <img src="/images/icons/order.png" alt="" class="size-5 opacity-70 group-hover:opacity-100">
                                <span class="ml-3 font-medium">Order Management</span>
                            </div>
                            <i class="fa-solid fa-angle-down transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-collapse class="mt-1 space-y-1 pl-4">
                            <a href="{{ route('dashboard.stock-record') }}"
                            wire:navigate
                            @class([
                                'block px-3 py-2 rounded-md transition-all text-sm',
                                'nav-link-active' => request()->routeIs('dashboard.stock-record'),
                                'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs('dashboard.stock-record')
                            ])>Stock Record</a>
                            <a href="{{ route('dashboard.pending_order') }}"
                            wire:navigate
                            @class([
                                'block px-3 py-2 rounded-md transition-all text-sm',
                                'nav-link-active' => request()->routeIs('dashboard.pending_order'),
                                'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs('dashboard.pending_order')
                            ])>Pending Order</a>
                        </div>
                    </aside>

                </nav>

                <!-- User Profile & Settings -->
                <div class="mt-auto pt-2 border-t border-gray-200">
                    <a href="#" class="flex items-center px-4 py-3 rounded-md text-gray-700 hover:bg-gray-50 transition-all group">
                        <i class="fas fa-cog w-5 text-gray-500"></i>
                        <span class="ml-3 text-sm font-medium">Settings</span>
                    </a>

                    <div class="flex items-center px-4 pt-3 rounded-md hover:bg-gray-50 transition-all cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                            <span class="text-gray-600 font-medium">JD</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">John Doe</p>
                            <p class="text-xs text-gray-500">Admin</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <main class="flex-1 md:ml-64 p-4 md:px-6 md:py-8 overflow-y-auto bg-gray-100">
                {{ $slot }}
            </main>
        </div>
    </div>

    @fluxScripts
</body>
</html>
