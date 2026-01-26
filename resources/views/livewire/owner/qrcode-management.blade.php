<div class="space-y-8">
    <!-- Header Section -->
    <div class="mt-6 px-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-[#78350F] rounded-lg shadow-md">
                    <i class="fas fa-tags text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Qr-Code Management
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Manage your bar Qr-Code, assign Qr-Code table and monitor activity.
                    </p>
                </div>
            </div>

            
            {{-- 🔘 Button to open modal --}}
            <button @click="openModal = true" class="btn-primary rounded-xl shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-qrcode"></i>
                Create Table Qr-Code
            </button>
        </div>
    </div>

    
    {{-- ✅ Summary Section --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Staff Card -->
        <div class="bg-white rounded-xl shadow-soft p-4 border border-l-4 border-[var(--mainColor)]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Table QR-Code</p>
                    <p class="text-3xl font-bold text-[var(--mainColor)] mt-2"></p>
                    <p class="text-xs text-gray-400 mt-1">Total number of table qr-code</p>
                </div>
                <div class="p-3 bg-[var(--terColor)] rounded-xl">
                    <i class="fas fa-users text-[var(--mainColor)] text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Staff Card -->
        <div class="bg-white rounded-xl shadow-soft p-4 border border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Staff QR-Code</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2"></h3>
                    <p class="text-xs text-gray-400 mt-1">Total number of staff qr-code</p>
                </div>
                <div class="p-3 bg-green-50 rounded-xl">
                    <i class="fas fa-user-check text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Inactive Staff Card -->
        <div class="bg-white rounded-xl shadow-soft p-4 border border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Inactive Staff</p>
                    <p class="text-3xl font-bold text-red-600 mt-2"></p>
                    <p class="text-xs text-gray-400 mt-1">Not available</p>
                </div>
                <div class="p-3 bg-red-50 rounded-xl">
                    <i class="fas fa-user-times text-red-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    
</div>
