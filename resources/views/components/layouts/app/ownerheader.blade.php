<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')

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
        </style>

    </head>
    <body class="min-h-screen bg-white">
            
        <div x-data="{ sidebarOpen: false }" class="flex flex-col min-h-screen">

            <header class="sticky top-0 z-30 bg-white md:ml-64 border-b border-gray-200">
                <div class="flex items-center justify-between px-4 py-3">
                    <!-- Left section: Hamburger menu for mobile -->
                    <div class="flex items-center md:hidden">
                        <button id="sidebarToggle" @click="sidebarOpen = !sidebarOpen" class=" text-gray-500  focus:outline-none mr-4">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <!-- Logo for mobile -->
                        <div class="flex items-center md:hidden">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            <span class="ml-2 font-bold text-indigo-600 dark:text-indigo-400">Dashboard</span>
                        </div>
                    </div>
                    
                    <!-- Center: Search bar -->
                    <div class="hidden md:flex items-center w-1/3 max-w-md">
                        <div class="relative w-full">
                            <input 
                                type="text" 
                                placeholder="Search..." 
                                class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-gray-800 dark:text-gray-200"
                            >
                            <div class="absolute left-3 top-2.5 text-gray-400 dark:text-gray-400">
                                <i class="fas fa-search"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right section: User menu and dark mode toggle -->
                    <div class="flex items-center space-x-4">
                        
                        <!-- Notifications -->
                        <button class="relative text-gray-600 dark:text-gray-300 hover:text-indigo-600 focus:outline-none">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-2.5 bg-red-500 text-white rounded-full text-xs h-4 w-4 flex items-center justify-center">3</span>
                        </button>
                        
                        <!-- User profile dropdown -->
                        <div class="relative">
                            <button id="userMenuButton" class="flex items-center text-sm focus:outline-none">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                                    <span class="text-indigo-600 dark:text-indigo-400 font-medium">JD</span>
                                </div>
                                <span class="ml-2 hidden md:inline text-gray-700 dark:text-gray-200">John Doe</span>
                                <i class="fas fa-chevron-down ml-1 text-gray-500 text-xs"></i>
                            </button>
                            
                            <!-- Dropdown menu -->
                            <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg py-1 z-50">
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">Profile</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">Settings</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">Sign out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex flex-1 overflow-hidden">
                <div  x-transition.opacity x-show="sidebarOpen" @click="sidebarOpen = false"  class="fixed inset-0 bg-black bg-opacity-50 z-20"></div>
                
                <div :class="{ '-translate-x-full': !sidebarOpen }" id="sidebar" class="mobile-sidebar w-full md:w-64 px-4 py-6 bg-white border-r border-gray-200 flex flex-col sidebar-transition md:translate-x-0 md:fixed md:top-0 md:bottom-0 sidebar-scroll transition transform duration-200 ease-in-out">
                    
                    <div class="flex items-center px-4 mb-8">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span class="ml-2 text-xl font-bold text-indigo-600 dark:text-indigo-400">Dashboard</span>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex-1 overflow-y-auto text-sm">
                        <a href="/dashboard" class="flex items-center px-4 py-2.5 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 hover:border-l-2 hover:border-indigo-500 transition-all group">
                            <i class="fas fa-home"></i>
                            <span class="ml-3 font-medium">Dashboard</span>
                        </a>

                        <a href="/websitepage" class="flex items-center px-4 py-2.5 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 hover:border-l-2 hover:border-indigo-500 transition-all group" wire:navigate>
                            <i class="fas fa-globe"></i>
                            <span class="ml-3 font-medium">Website Page</span>
                        </a>

                        <a href="/product_details" class="flex items-center px-4 py-2.5 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all group" wire:navigate>
                            <i class="fas fa-shopping-cart"></i>
                            <span class="ml-3 font-medium">Product Details</span>
                        </a>
                        
                        <a href="/category_management" class="flex items-center px-4 py-2.5 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all group" wire:navigate>
                            <i class="fas fa-shopping-cart"></i>
                            <span class="ml-3 font-medium">Product Category</span>
                        </a>
                        
                        <a href="/staff_management" class="flex items-center px-4 py-2.5 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all group" wire:navigate>
                            <i class="fas fa-shopping-cart"></i>
                            <span class="ml-3 font-medium">Staff Management</span>
                        </a>
                        
                        <a href="/stock_keeper" class="flex items-center px-4 py-2.5 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all group" wire:navigate>
                            <i class="fas fa-shopping-cart"></i>
                            <span class="ml-3 font-medium">Daily Staff Record </span>
                        </a>
                        
                        <a href="/stock_record" class="flex items-center px-4 py-2.5 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-all group" wire:navigate>
                            <i class="fas fa-shopping-cart"></i>
                            <span class="ml-3 font-medium">Total Stock Record</span>
                        </a>
                        
                    </nav>

                    <!-- User Profile & Settings -->
                    <div class="mt-auto pt-5 border-t border-gray-200">
                        <a href="#" class="flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 transition-all group mb-4">
                            <i class="fas fa-cog"></i>
                            <span class="ml-3 font-medium">Settings</span>
                        </a>

                        <div class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-all cursor-pointer">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                            <span class="text-indigo-600 dark:text-indigo-400 font-medium">JD</span>
                            </div>
                            <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">John Doe</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Admin</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <main class="flex-1 md:ml-64 p-4 md:px-6 md:py-8 overflow-y-auto bg-[--fourthColor]">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @fluxScripts
    </body>
</html>
