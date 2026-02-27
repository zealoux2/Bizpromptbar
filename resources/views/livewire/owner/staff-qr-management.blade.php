<div class="space-y-8" x-data="{ openModal: false }" x-cloak>
    <!-- Header Section -->
    <div class="mt-6 px-6">
        <div class="md:flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="p-2.5 rounded-lg" style="background-color: var(--mainColor);">
                    <i class="fas fa-qrcode text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 tracking-tight">
                        Staff QR-Code Management
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Manage staff QR codes, track scans and monitor activity
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Section -->
    <div class="mt-6 px-6">
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50/50">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
                            <i class="fas fa-chart-line" style="color: var(--mainColor);"></i>
                            Staff QR Code Overview
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Summary of your staff QR code statistics
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <!-- Progress Bar -->
                <div class="w-full bg-gray-100 rounded-full h-1 mb-8">
                    <div class="h-1 rounded-full transition-all duration-500" style="width: 45%; background-color: var(--mainColor);"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Total QR Codes Card -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total QR Codes</p>
                                <p class="text-2xl font-semibold mt-2" style="color: var(--mainColor);">{{$totalQrCode}}</p>
                                <p class="text-xs text-gray-400 mt-1">Total staff QR codes</p>
                            </div>
                            <div class="p-3 bg-gray-100 rounded-lg">
                                <i class="fas fa-users text-xl" style="color: var(--mainColor);"></i>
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

    <!-- QR Code Staff Table -->
    <div class="px-6">
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <!-- Table Header -->
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50/50">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    @if(count($selectedStaffQrcode) > 0)
                        <button onclick="confirmBulkDelete()"
                            @if(empty($selectedStaffQrcode)) disabled @endif
                            class="inline-flex items-center px-3 py-2 text-sm font-medium text-red-700 bg-red-50 border border-red-200 rounded-md hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-trash mr-2"></i>
                            Delete Selected ({{ count($selectedStaffQrcode) }})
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
                            {{ $QrCodeList->count() }} of {{ $totalQrCode }} staff QR codes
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
                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </th>
                            <th class="px-6 py-3 text-left">#</th>
                            <th class="px-6 py-3 text-left">Staff Name</th>
                            <th class="px-6 py-3 text-center">Today's Scan</th>
                            <th class="px-6 py-3 text-center">Total Scan</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-center">QR Code</th>
                            <th class="px-6 py-3 text-center">Last Scan</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($QrCodeList as $staffqr)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-4 py-3 text-center">
                                    <input type="checkbox" wire:model.live="selectedStaffQrcode" value="{{ $staffqr->id }}" 
                                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </td>

                                <td class="px-6 py-3 text-sm text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $staffqr->name }}</p>
                                </td>

                                <td class="px-6 py-3 text-sm text-gray-600 text-center">
                                    {{ $staffqr->scans_today }}
                                </td>

                                <td class="px-6 py-3 text-sm text-gray-600 text-center">
                                    {{ $staffqr->scans_total }}
                                </td>

                                <td class="px-6 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $staffqr->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($staffqr->status) }}
                                    </span>
                                </td>

                                <td class="px-6 py-3">
                                    <div class="flex flex-col items-center">
                                        <a href="{{ asset($staffqr->qr_code) }}" target="_blank">
                                            <img src="{{ asset($staffqr->qr_code) }}" alt="QR Code" 
                                                class="w-8 h-8 object-contain border border-gray-200 rounded hover:border-gray-400 transition-colors">
                                        </a>
                                        <button onclick="copyLink('{{ $staffqr->link }}')" 
                                            class="mt-1 text-xs text-blue-600 hover:text-blue-800 flex items-center gap-1">
                                            <i class="fas fa-link"></i>
                                            Copy Link
                                        </button>
                                    </div>
                                </td>

                                <td class="px-6 py-3 text-sm text-gray-600 text-center">
                                    {{ $staffqr->last_scanned_at ? $staffqr->last_scanned_at->format('Y-m-d H:i') : 'Never' }}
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
                                        
                                        <!-- Activate / Deactivate -->
                                        <button wire:click="toggleStatus({{ $staffqr->id }})" 
                                            class="w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                                            @if($staffqr->status === 'active')
                                                <i class="fas fa-user-slash text-red-500 w-4"></i>
                                                <span class="text-red-600">Deactivate</span>
                                            @else
                                                <i class="fas fa-user-check text-green-500 w-4"></i>
                                                <span class="text-green-600">Activate</span>
                                            @endif
                                        </button>

                                        <div class="border-t border-gray-100 my-1"></div>

                                        <!-- Delete -->
                                        <button onclick="confirmDelete({{ $staffqr->id }})" 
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
                                        <p class="text-sm font-medium text-gray-900">No staff QR codes found</p>
                                        <p class="text-sm text-gray-500 mt-1">Generate staff QR codes to get started</p>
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

    <!-- JavaScript (unchanged - functional only) -->
    <script>
        document.addEventListener('livewire:init', () => {
            window.confirmDelete = function(staffqrId) {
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
                        Livewire.dispatch("delete-staffQr-confirmed", { staffqrId });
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

    <!-- SweetAlert Delete Notifications -->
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

    <!-- SweetAlert Copy Link Notifications -->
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

    <!-- SweetAlert Status Changed Notifications -->
    <script>
        window.addEventListener('status-changed', event => {
            Swal.fire({
                title: event.detail.status === 'active' ? 'Activated!' : 'Deactivated!',
                text: event.detail.message,
                icon: event.detail.status === 'active' ? 'success' : 'warning',
                confirmButtonColor: '#10B981',
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: false,
            });
        });
    </script>
</div>