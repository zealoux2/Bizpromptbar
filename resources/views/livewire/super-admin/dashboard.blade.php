<div class="lg:ml-64 min-h-screen transition-all duration-300">
    @include('livewire.super-admin.header')

    <!-- Dashboard Content -->
    <main class="p-4 sm:p-6">
        <!-- Welcome Banner -->
        <div class="mb-8 rounded-lg md:px-6 md:py-10 p-4 text-white relative overflow-hidden" 
                style="background: linear-gradient(145deg, var(--mainColor), var(--secColor));">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-32 translate-x-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-24 -translate-x-24"></div>

            <div class="relative z-10 md:flex justify-between items-center space-y-3">
                <div class="">
                    <h2 class="text-2xl font-bold">Welcome back, John! 👋</h2>
                    <p class="text-white/80">Here's what's happening with your dashboard today.</p>
                </div>

                <button class="px-6 py-2 bg-white/20 backdrop-blur-sm rounded-lg text-sm font-medium hover:bg-white/30 transition-colors">
                    <i class="fas fa-calendar-alt mr-2"></i>View Schedule
                </button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users Card -->
            <div class="bg-white rounded-lg p-5 shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm">Total Users</h3>
                        <p class="text-2xl font-bold mt-1 text-gray-800">
                            {{ $totalUsers }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            <span class="text-green-500 font-medium">↑ 23</span> new users
                        </p>
                    </div>
                    <div class="flex items-center p-2 rounded-lg bg-blue-100 w-fit h-fit">
                        <i class="fas fa-users text-blue-600 text-md"></i> 
                    </div>
                </div>
            </div>

            <!-- Total Active Bars Card -->
            <div class="bg-white rounded-lg p-5 shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm">Total Active Bars</h3>
                        <p class="text-2xl font-bold mt-1 text-gray-800">
                            {{ $activeBars }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            <span class="text-green-500 font-medium">↑ 23</span> from last month
                        </p>
                    </div>
                    <div class="flex items-center p-2 rounded-lg bg-green-100 w-fit h-fit">
                        <i class="fas fa-store-alt text-green-600 text-md"></i> 
                    </div>
                </div>
            </div>

            <!-- Total Disabled Bars Card -->
            <div class="bg-white rounded-lg p-5 shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm">Total Disabled Bars</h3>
                        <p class="text-2xl font-bold mt-1 text-gray-800">
                            {{ $inactiveBars }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            <span class="text-green-500 font-medium">↑ 23</span> from last month
                        </p>
                    </div>
                    <div class="flex items-center p-2 rounded-lg bg-red-100 w-fit h-fit">
                        <i class="fas fa-store-alt text-red-600 text-md"></i> 
                    </div>
                </div>
            </div>

            <!-- Product Templates Card -->
            <div class="bg-white rounded-lg p-5 shadow">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm">Product Templates</h3>
                        <p class="text-2xl font-bold mt-1 text-gray-800">
                            {{ $totalProductTemplates }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            <span class="text-green-500 font-medium">↑ 23</span> new templates
                        </p>
                    </div>
                    <div class="flex items-center p-2 rounded-lg bg-green-100 w-fit h-fit">
                        <i class="fas fa-layer-group text-green-600 text-md"></i> 
                    </div>
                </div>
            </div>

        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Revenue Chart -->
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Revenue Overview</h2>
                        <p class="text-sm text-gray-500">Monthly revenue breakdown</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-sm rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-download mr-2"></i>Export
                        </button>
                        <select class="px-4 py-2 text-sm rounded-lg border border-gray-200 focus:outline-none focus:border-gray-300">
                            <option>This Year</option>
                            <option>Last Year</option>
                        </select>
                    </div>
                </div>
                <div class="h-80 relative">
                    <!-- Modern Chart Visualization -->
                    <div class="absolute inset-0 flex items-end justify-between gap-2 px-4">
                        <div class="flex-1 flex flex-col items-center gap-2 group">
                            <div class="relative w-full">
                                <div class="w-full rounded-t-lg transition-all duration-300 group-hover:opacity-80" 
                                        style="height: 120px; background: linear-gradient(to top, var(--mainColor), var(--secColor));"></div>
                                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    $12.4k
                                </div>
                            </div>
                            <span class="text-xs font-medium text-gray-500">Jan</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2 group">
                            <div class="relative w-full">
                                <div class="w-full rounded-t-lg transition-all duration-300 group-hover:opacity-80" 
                                        style="height: 180px; background: linear-gradient(to top, var(--mainColor), var(--secColor));"></div>
                                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    $18.2k
                                </div>
                            </div>
                            <span class="text-xs font-medium text-gray-500">Feb</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2 group">
                            <div class="relative w-full">
                                <div class="w-full rounded-t-lg transition-all duration-300 group-hover:opacity-80" 
                                        style="height: 150px; background: linear-gradient(to top, var(--mainColor), var(--secColor));"></div>
                                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    $15.7k
                                </div>
                            </div>
                            <span class="text-xs font-medium text-gray-500">Mar</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2 group">
                            <div class="relative w-full">
                                <div class="w-full rounded-t-lg transition-all duration-300 group-hover:opacity-80" 
                                        style="height: 210px; background: linear-gradient(to top, var(--mainColor), var(--secColor));"></div>
                                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    $21.3k
                                </div>
                            </div>
                            <span class="text-xs font-medium text-gray-500">Apr</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2 group">
                            <div class="relative w-full">
                                <div class="w-full rounded-t-lg transition-all duration-300 group-hover:opacity-80" 
                                        style="height: 165px; background: linear-gradient(to top, var(--mainColor), var(--secColor));"></div>
                                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    $17.8k
                                </div>
                            </div>
                            <span class="text-xs font-medium text-gray-500">May</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2 group">
                            <div class="relative w-full">
                                <div class="w-full rounded-t-lg transition-all duration-300 group-hover:opacity-80" 
                                        style="height: 195px; background: linear-gradient(to top, var(--mainColor), var(--secColor));"></div>
                                <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    $19.6k
                                </div>
                            </div>
                            <span class="text-xs font-medium text-gray-500">Jun</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Traffic Sources -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Traffic Sources</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                <i class="fab fa-google text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Google</p>
                                <p class="text-xs text-gray-400">Search Engine</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">34.5%</p>
                            <p class="text-xs text-green-500">+4.2%</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-600/10 flex items-center justify-center">
                                <i class="fab fa-facebook-f text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Facebook</p>
                                <p class="text-xs text-gray-400">Social Media</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">22.8%</p>
                            <p class="text-xs text-green-500">+2.1%</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                                <i class="fab fa-twitter text-purple-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Twitter</p>
                                <p class="text-xs text-gray-400">Social Media</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">18.3%</p>
                            <p class="text-xs text-red-500">-1.2%</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                                <i class="fas fa-envelope text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Email</p>
                                <p class="text-xs text-gray-400">Direct</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">24.4%</p>
                            <p class="text-xs text-green-500">+5.7%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Quick Actions -->
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-gray-900">Quick Actions</h2>
                    <a href="#" class="text-sm font-medium hover:underline" style="color: var(--mainColor);">View All</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="/super-admin/product-templates" 
                        class="flex flex-col items-center gap-3 p-4 rounded-lg border border-gray-100 hover:border-gray-200 transition-all duration-300 group">
                        <div class="w-14 h-14 rounded-lg flex items-center justify-center text-white text-xl group-hover:scale-110 transition-transform" 
                                style="background: linear-gradient(145deg, var(--mainColor), var(--secColor));">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Templates</span>
                    </a>
                    
                    <a href="/super-admin/product-template-categories" 
                        class="flex flex-col items-center gap-3 p-4 rounded-lg border border-gray-100 hover:border-gray-200 transition-all duration-300 group">
                        <div class="w-14 h-14 rounded-lg flex items-center justify-center text-white text-xl group-hover:scale-110 transition-transform" 
                                style="background: linear-gradient(145deg, var(--secColor), var(--mainColor));">
                            <i class="fas fa-tags"></i>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Categories</span>
                    </a>
                    
                    <a href="#" 
                        class="flex flex-col items-center gap-3 p-4 rounded-lg border border-gray-100 hover:border-gray-200 transition-all duration-300 group">
                        <div class="w-14 h-14 rounded-lg flex items-center justify-center text-white text-xl group-hover:scale-110 transition-transform" 
                                style="background: linear-gradient(145deg, var(--mainColor), var(--secColor));">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Analytics</span>
                    </a>
                    
                    <a href="#" 
                        class="flex flex-col items-center gap-3 p-4 rounded-lg border border-gray-100 hover:border-gray-200 transition-all duration-300 group">
                        <div class="w-14 h-14 rounded-lg flex items-center justify-center text-white text-xl group-hover:scale-110 transition-transform" 
                                style="background: linear-gradient(145deg, var(--secColor), var(--mainColor));">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <span class="text-xs font-medium text-gray-700 text-center">Manage Users</span>
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-gray-900">Recent Activity</h2>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">12 new</span>
                </div>
                <div class="space-y-4">
                    <div class="flex items-start gap-3 group hover:bg-gray-50 p-2 rounded-lg transition-colors">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm flex-shrink-0" 
                                style="background: linear-gradient(145deg, var(--mainColor), var(--secColor));">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">New template added</p>
                            <p class="text-xs text-gray-400">2 minutes ago</p>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    </div>
                    
                    <div class="flex items-start gap-3 group hover:bg-gray-50 p-2 rounded-lg transition-colors">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm flex-shrink-0" 
                                style="background: linear-gradient(145deg, var(--secColor), var(--mainColor));">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">New user registered</p>
                            <p class="text-xs text-gray-400">1 hour ago</p>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    </div>
                    
                    <div class="flex items-start gap-3 group hover:bg-gray-50 p-2 rounded-lg transition-colors">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm flex-shrink-0" 
                                style="background: linear-gradient(145deg, var(--mainColor), var(--secColor));">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">Product updated</p>
                            <p class="text-xs text-gray-400">3 hours ago</p>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                    </div>
                    
                    <div class="flex items-start gap-3 group hover:bg-gray-50 p-2 rounded-lg transition-colors">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm flex-shrink-0" 
                                style="background: linear-gradient(145deg, var(--secColor), var(--mainColor));">
                            <i class="fas fa-trash"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">Template removed</p>
                            <p class="text-xs text-gray-400">5 hours ago</p>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    </div>
                </div>
                
                <button class="w-full mt-4 py-3 text-sm font-medium rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                    View All Activity
                </button>
            </div>
        </div>

        <!-- Data Table Section -->
        <div class="mt-8 bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Recent Products</h2>
                    <p class="text-sm text-gray-500">Latest products added to your store</p>
                </div>
                <button class="px-4 py-2 text-sm text-white rounded-lg transition-colors hover:opacity-90" 
                        style="background: linear-gradient(145deg, var(--mainColor), var(--secColor));">
                    <i class="fas fa-plus mr-2"></i>Add New
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="pb-4">Product</th>
                            <th class="pb-4">Category</th>
                            <th class="pb-4">Price</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr class="border-t border-gray-100">
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-gray-100"></div>
                                    <span class="font-medium text-gray-900">Wireless Headphones</span>
                                </div>
                            </td>
                            <td class="py-4">Electronics</td>
                            <td class="py-4 font-medium">$89.99</td>
                            <td class="py-4">
                                <span class="px-3 py-1 bg-green-100 text-green-600 text-xs rounded-full">Active</span>
                            </td>
                            <td class="py-4">
                                <button class="text-gray-400 hover:text-gray-600 mr-3">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-gray-400 hover:text-red-600">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="border-t border-gray-100">
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-gray-100"></div>
                                    <span class="font-medium text-gray-900">Smart Watch Pro</span>
                                </div>
                            </td>
                            <td class="py-4">Wearables</td>
                            <td class="py-4 font-medium">$299.99</td>
                            <td class="py-4">
                                <span class="px-3 py-1 bg-green-100 text-green-600 text-xs rounded-full">Active</span>
                            </td>
                            <td class="py-4">
                                <button class="text-gray-400 hover:text-gray-600 mr-3">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-gray-400 hover:text-red-600">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="border-t border-gray-100">
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-gray-100"></div>
                                    <span class="font-medium text-gray-900">Gaming Mouse</span>
                                </div>
                            </td>
                            <td class="py-4">Gaming</td>
                            <td class="py-4 font-medium">$59.99</td>
                            <td class="py-4">
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-600 text-xs rounded-full">Pending</span>
                            </td>
                            <td class="py-4">
                                <button class="text-gray-400 hover:text-gray-600 mr-3">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-gray-400 hover:text-red-600">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
