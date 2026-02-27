<div class="space-y-8" x-data="{ openModal: false }" x-cloak>
    <!-- Header Section -->
    <div class="mt-6 md:px-1">
        <div class="md:flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="p-2.5 bg-gray-900 rounded-lg">
                    <i class="fas fa-qrcode text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 tracking-tight">
                        QR-Code Management
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Manage table QR codes, assign to tables and monitor scan activity
                    </p>
                </div>
            </div>

            <button @click="openModal = true" 
                class="mt-5 md:mt-0 inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-[var(--mainColor)] rounded-md hover:bg-[var(--secColor)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-qrcode mr-2"></i>
                Create Table QR Code
            </button>
        </div>
    </div>

    <!-- Summary Section -->
    <div class="mt-6">
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50/50">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
                            <i class="fas fa-chart-line text-gray-600"></i>
                            Table QR Code Overview
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Summary of your table QR code statistics
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <!-- Progress Bar -->
                <div class="w-full bg-gray-100 rounded-full h-1 mb-8">
                    <div class="bg-[var(--mainColor)] h-1 rounded-full transition-all duration-500" style="width: 45%"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Total QR Codes Card -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total QR Codes</p>
                                <p class="text-2xl font-semibold text-gray-900 mt-2">{{$totalQrCode}}</p>
                                <p class="text-xs text-gray-400 mt-1">All table QR codes</p>
                            </div>
                            <div class="p-3 bg-gray-100 rounded-lg">
                                <i class="fas fa-qrcode text-gray-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Active QR Codes Card -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Active QR Codes</p>
                                <p class="text-2xl font-semibold text-green-600 mt-2">{{$activeQrCode}}</p>
                                <p class="text-xs text-gray-400 mt-1">Currently active</p>
                            </div>
                            <div class="p-3 bg-green-50 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Inactive QR Codes Card -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Inactive QR Codes</p>
                                <p class="text-2xl font-semibold text-red-600 mt-2">{{$inactiveQrCode}}</p>
                                <p class="text-xs text-gray-400 mt-1">Currently inactive</p>
                            </div>
                            <div class="p-3 bg-red-50 rounded-lg">
                                <i class="fas fa-times-circle text-red-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- QR Code Table -->
    <div class="">
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <!-- Table Header -->
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50/50">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    @if(count($selectedTableQrcode) > 0)
                        <button onclick="confirmBulkDelete()"
                            @if(empty($selectedTableQrcode)) disabled @endif
                            class="inline-flex items-center px-3 py-2 text-sm font-medium text-red-700 bg-red-50 border border-red-200 rounded-md hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-trash mr-2"></i>
                            Delete Selected ({{ count($selectedTableQrcode) }})
                        </button>
                    @endif

                    <div class="flex items-center gap-3 ml-auto">
                        <select wire:model.live="perPage" 
                            class="pl-3 pr-8 py-2 text-sm border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <option value="10">10 per page</option>
                            <option value="25">25 per page</option>
                            <option value="50">50 per page</option>
                            <option value="100">100 per page</option>
                        </select>

                        <div class="text-sm text-gray-600">
                            {{ $QrCodeList->count() }} of {{ $totalQrCode }} QR codes
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
                    <thead class="bg-gray-50">
                        <tr class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-3 text-center w-12">
                                <input type="checkbox" wire:model.live="selectAll" 
                                    class="rounded border-gray-300 text-[var(--mainColor)] focus:ring-blue-500">
                            </th>
                            <th class="px-6 py-3 text-left">#</th>
                            <th class="px-6 py-3 text-left">Table Name</th>
                            <th class="px-6 py-3 text-center">Today's Scan</th>
                            <th class="px-6 py-3 text-center">Total Scan</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-center">QR Code</th>
                            <th class="px-6 py-3 text-center">Last Scan</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($QrCodeList as $tableqr)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-4 py-3 text-center">
                                    <input type="checkbox" wire:model.live="selectedTableQrcode" value="{{ $tableqr->id }}" 
                                        class="rounded border-gray-300 text-[var(--mainColor)] focus:ring-blue-500">
                                </td>

                                <td class="px-6 py-3 text-sm text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $tableqr->label }}</p>
                                </td>

                                <td class="px-6 py-3 text-sm text-gray-600 text-center">
                                    {{ $tableqr->scans_today }}
                                </td>

                                <td class="px-6 py-3 text-sm text-gray-600 text-center">
                                    {{ $tableqr->scans_total }}
                                </td>

                                <td class="px-6 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $tableqr->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($tableqr->status) }}
                                    </span>
                                </td>

                                <td class="px-6 py-3">
                                    <div class="flex flex-col items-center">
                                        <a href="{{ asset($tableqr->qr_image_path) }}" target="_blank">
                                            <img src="{{ asset($tableqr->qr_image_path) }}" alt="QR Code" 
                                                class="w-8 h-8 object-contain border border-gray-200 rounded hover:border-gray-400 transition-colors">
                                        </a>
                                        <button onclick="copyLink('{{ $tableqr->qr_link }}')" 
                                            class="mt-1 text-xs text-[var(--mainColor)] hover:text-blue-800 flex items-center gap-1">
                                            <i class="fas fa-link"></i>
                                            Copy Link
                                        </button>
                                    </div>
                                </td>

                                <td class="px-6 py-3 text-sm text-gray-600 text-center">
                                    {{ $tableqr->last_scanned_at ? $tableqr->last_scanned_at->format('Y-m-d H:i') : 'Never' }}
                                </td>

                                <td class="px-6 py-3 text-right relative" x-data="{ open: false }">
                                    <button @click="open = !open" 
                                        class="p-1.5 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-ellipsis-v text-gray-600"></i>
                                    </button>

                                    <div x-show="open" @click.outside="open = false" 
                                        x-transition:enter="transition ease-out duration-100"
                                        x-transition:enter-start="transform opacity-0 scale-95"
                                        x-transition:enter-end="transform opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-75"
                                        x-transition:leave-start="transform opacity-100 scale-100"
                                        x-transition:leave-end="transform opacity-0 scale-95"
                                        class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50 text-left">
                                        
                                        <button wire:click="toggleStatus({{ $tableqr->id }})" 
                                            class="w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                                            @if($tableqr->status === 'active')
                                                <i class="fas fa-user-slash text-red-500 w-4"></i>
                                                <span class="text-red-600">Deactivate</span>
                                            @else
                                                <i class="fas fa-user-check text-green-500 w-4"></i>
                                                <span class="text-green-600">Activate</span>
                                            @endif
                                        </button>

                                        <div class="border-t border-gray-100 my-1"></div>

                                        <button onclick="confirmDelete({{ $tableqr->id }})" 
                                            class="w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                                            <i class="fas fa-trash w-4"></i>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-qrcode text-4xl text-gray-300 mb-3"></i>
                                        <p class="text-sm font-medium text-gray-900">No QR codes found</p>
                                        <p class="text-sm text-gray-500 mt-1">Create your first table QR code to get started</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $QrCodeList->links() }}
            </div>
        </div>
    </div>

    <!-- Create QR Code Modal -->
    <div x-show="openModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center h-full bg-black/50 backdrop-blur-sm">
        
        <div x-show="openModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.away="openModal = false"
            class="bg-white rounded-lg shadow-xl w-full max-w-2xl relative">

            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Create Table QR Codes</h2>
                        <p class="text-sm text-gray-500 mt-1">Generate QR codes for your tables</p>
                    </div>
                    <button @click="openModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <form wire:submit.prevent="createTableQr" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Table Prefix -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Table Prefix
                            </label>
                            <input
                                type="text"
                                wire:model.defer="prefix"
                                placeholder="Table / VIP / Booth"
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                            >
                            @error('prefix')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Number of Tables -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Number of Tables
                            </label>
                            <input
                                type="number"
                                wire:model.defer="quantity"
                                min="1"
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                            >
                            @error('quantity')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status
                            </label>
                            <select
                                wire:model.defer="status"
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                            >
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end pt-4 border-t border-gray-200">
                        <button type="button" @click="openModal = false"
                            class="px-4 py-2 mr-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" 
                            class="px-4 py-2 text-sm font-medium text-white bg-[var(--mainColor)] rounded-md hover:bg-[var(--secColor)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove>
                                <i class="fas fa-save mr-2"></i>
                                Create QR Codes
                            </span>
                            <span wire:loading>
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                Processing...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript (unchanged - functional only) -->
    <script>
        document.addEventListener('livewire:init', () => {
            window.confirmDelete = function(tableqrId) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete it!",
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "No, cancel!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: "Deleting...",
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                        Livewire.dispatch("delete-tableQr-confirmed", { tableqrId });
                    }
                });
            };

            window.confirmBulkDelete = function () {
                Swal.fire({
                    title: "Delete selected QR codes?",
                    text: "This action cannot be undone!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete them!",
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancel"
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: "Deleting...",
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                        Livewire.find(
                            document.querySelector('[wire\\:id]').getAttribute('wire:id')
                        ).call('deleteSelected');
                    }
                });
            };
        });
    </script>

    <script>
        function copyLink(link) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(link).then(() => {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Link copied successfully!',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }).catch(() => showCopyError());
            } else {
                const textArea = document.createElement("textarea");
                textArea.value = link;
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Link copied successfully!',
                        showConfirmButton: false,
                        timer: 2000
                    });
                } catch (err) {
                    showCopyError();
                }
                document.body.removeChild(textArea);
            }
        }

        function showCopyError() {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'Failed to copy link. Check browser permissions.',
                showConfirmButton: false,
                timer: 2000
            });
        }
    </script>

    <!-- SweetAlert Notifications -->
    @if (session()->has('deleted'))
        <script>
            Swal.fire({
                icon: "success",
                timerProgressBar: true,
                title: "{{ session('deleted') }}",
                showConfirmButton: false,
                timer: 2000,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
        </script>
    @endif

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('table-qr-created', ({ message }) => {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Table QR codes generated successfully.',
                    confirmButtonColor: '#10B981'
                });
            });
        });
    </script>

    <script>
        window.addEventListener('status-changed', event => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                title: event.detail.status === 'active' ? 'Activated!' : 'Deactivated!',
                text: event.detail.message,
                icon: event.detail.status === 'active' ? 'success' : 'warning',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#fff',
                iconColor: event.detail.status === 'active' ? '#10B981' : '#F59E0B'
            });
        });
    </script>
</div>