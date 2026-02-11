<div class="space-y-8" x-data="{ openModal: false }" x-cloak>
    <!-- Header Section -->
    <div class="mt-6 px-6">
        <div class="md:flex justify-between items-center">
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
            <button @click="openModal = true" class="btn-primary rounded-xl shadow-sm flex items-center gap-2 mt-5 md:mt-0">
                <i class="fa-solid fa-qrcode"></i>
                Create Table Qr-Code
            </button>
        </div>
    </div>

    
    {{-- ✅ Summary Section --}}
    <!-- Product Overview Card -->
    <div class="mt-6">
        <div class="bg-white rounded-xl shadow-soft p-6 border border-gray-100">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-chart-line text-[var(--mainColor)]"></i>
                        Table Qr-Code Overview
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">
                        Summary of your bar's table Qr-Code statistics
                    </p>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="w-full bg-gray-200 rounded-full h-0.5 mb-6">
                <div class="bg-[var(--mainColor)] h-0.5 rounded-full transition-all duration-500" style="width: 45%"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Staff Card -->
                <div class="bg-white rounded-xl shadow-soft p-4 border border-l-4 border-[var(--mainColor)]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Table QR-Code</p>
                            <h3 class="text-3xl font-bold text-[var(--mainColor)] mt-2">{{$totalQrCode}}</h3>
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
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Active QR-Code</p>
                            <h3 class="text-3xl font-bold text-green-600 mt-2">{{$activeQrCode}}</h3>
                            <p class="text-xs text-gray-400 mt-1">Total number of Active qr-code</p>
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
                            <h3 class="text-3xl font-bold text-red-600 mt-2">{{$inactiveQrCode}}</h3>
                            <p class="text-xs text-gray-400 mt-1">Total number of inactive qr-code</p>
                        </div>
                        <div class="p-3 bg-red-50 rounded-xl">
                            <i class="fas fa-user-times text-red-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- ✅ QrCode Table --}}
    <div class="bg-white rounded-xl shadow-soft p-4 md:p-6 border border-[var(--mainColor)] border-b-4">
        <div class="flex flex-wrap gap-4 items-center justify-between mb-6 pb-4 border-b border-gray-100">
            @if(count($selectedTableQrcode) > 0)
                <button onclick="confirmBulkDelete()"
                    @if(empty($selectedTableQrcode)) disabled @endif
                    class="bg-red-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-red-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    Delete Selected ({{ count($selectedTableQrcode) }})
                </button>
            @endif
            
            <select wire:model.live="perPage" class="border border-gray-300 rounded-lg h-10 w-20 px-3 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>

            <div class="text-sm text-gray-500">
                {{ $QrCodeList->count() }} of {{ $totalQrCode }} table Qr-Code
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-200">
            <table class="w-full text-sm text-nowrap">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="p-4 text-center">
                            <input type="checkbox" wire:model.live="selectAll" class="rounded border-gray-300"
                            >
                        </th>
                        <th class="px-6 py-4 text-left font-medium">#</th>
                        <th class="px-6 py-4 text-left font-medium">Table Name</th>
                        <th class="px-6 py-4 text-center font-medium">Today's Scan</th>
                        <th class="px-6 py-4 text-center font-medium">Total Scan</th>
                        <th class="px-6 py-4 text-center font-medium">Status</th>
                        <th class="px-6 py-4 text-center font-medium">Qr Code</th>
                        <th class="px-6 py-4 text-center font-medium">Last Scan</th>
                        <th class="px-6 py-4 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse ($QrCodeList as $tableqr)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="p-4 text-center">
                                <input type="checkbox" wire:model.live="selectedTableQrcode" value="{{ $tableqr->id }}" class="rounded border-gray-300">
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">{{ $loop->iteration }}</p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">{{ $tableqr->label }}</p>
                            </td>

                            <td class="py-4 px-6">
                                <p class="font-medium text-center text-gray-800">{{ $tableqr->scans_today }}</p>
                            </td>

                            <td class="py-4 px-6">
                                <p class="font-medium text-center text-gray-800">{{ $tableqr->scans_total }}</p>
                            </td>


                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $tableqr->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($tableqr->status) }}
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <a href="{{ asset($tableqr->qr_image_path) }}" target="_blank">
                                    <img src="{{ asset($tableqr->qr_image_path) }}" alt="QR Code" class="size-8 rounded object-contain hover:size-10 hover:border hover:border-green-300 mx-auto"/>
                                </a>

                                <button 
                                    onclick="copyLink('{{ $tableqr->qr_link }}')" 
                                    class="text-blue-600 hover:text-green-600 text-xs text-center cursor-pointer pt-2 underline"
                                    title="Copy link to clipboard"
                                >
                                    <i class="fas fa-link text-center"></i> Copy Link
                                </button>
                            </td>

                            <td class="py-4 px-6">
                                <p class="font-medium text-center text-gray-800">{{ $tableqr->last_scanned_at ? $tableqr->last_scanned_at->format('H:i:Y') : '00:00:0000'}}</p>
                            </td>

                            <td class="px-6 py-4 text-right" x-data="{ open: false }">
                                <button @click="open = !open" class="p-2 rounded-lg hover:bg-gray-200 transition cursor-pointer">
                                    <i class="fas fa-ellipsis-v text-gray-600"></i>
                                </button>

                                <div x-show="open" @click.outside="open = false" x-transition class="absolute right-6 mt-2 mb-6 w-44 bg-white border border-gray-200 rounded-xl shadow-lg z-50">
                                    
                                    <!-- <button wire:click="editStaff({{ $tableqr->id }})" class="w-full px-4 py-2 text-left text-sm hover:bg-gray-100 flex items-center gap-2">
                                        <i class="fas fa-edit text-blue-600"></i>
                                        Edit
                                    </button> -->

                                    <!-- Activate / Deactivate -->
                                    <button wire:click="toggleStatus({{ $tableqr->id }})" class="w-full px-4 py-2 text-left text-sm hover:bg-gray-100 flex items-center gap-2">
                                        <i class="fas {{ $tableqr->status === 'active' ? 'fa-user-slash text-red-600' : 'fa-user-check text-green-600' }}"></i>
                                        {{ $tableqr->status === 'active' ? 'Deactivate' : 'Activate' }}
                                    </button>

                                    <!-- Divider -->
                                    <div class="border-t my-1"></div>

                                    <!-- Delete -->
                                    <button onclick="confirmDelete({{ $tableqr->id }})" class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                                        <i class="fas fa-trash"></i>
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="fas fa-users text-4xl mb-3"></i>
                                    <p class="font-medium text-gray-500">No staff members yet</p>
                                    <p class="text-sm mt-1">Add your first staff member to get started</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">
                {{ $QrCodeList->links() }}
            </div>
        </div>

        <select wire:model.live="perPage" class="border border-gray-300 rounded-lg mt-5 h-10 px-3 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
    </div>


    
    {{-- 🧩 Add Table QrCode Modal --}}
    <div x-show="openModal" x-on:open-staff-modal.window="openModal = true"
        x-transition.opacity.duration.300ms class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div x-show="openModal"
            x-transition.scale.duration.300ms @click.away="openModal = false"
            class="bg-white rounded-xl shadow-xl w-full max-w-2xl relative">

            <div class="p-4 text-white rounded-t-xl" style="background-color: var(--mainColor);">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold">Add New Sale</h2>
                        <p class="text-blue-100 mt-1 text-sm">Complete the form below to record a new sale</p>
                    </div>

                    <button @click="openModal = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="mt-6 p-5">
                <form wire:submit.prevent="createTableQr" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        {{-- Table Prefix --}}
                        <div>
                            <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                <i class="fas fa-tag text-green-600 text-sm"></i> Table Prefix
                            </label>

                            <input
                                type="text"
                                wire:model.defer="prefix"
                                placeholder="Table / VIP / Booth"
                                class="w-full border border-gray-300 rounded-md px-4 py-3 text-sm focus:ring-2 focus:ring-green-500"
                            >

                            @error('prefix')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Number of Tables --}}
                        <div>
                            <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                <i class="fas fa-sort-numeric-up text-green-600 text-sm"></i> Number of Tables
                            </label>

                            <input
                                type="number"
                                wire:model.defer="quantity"
                                min="1"
                                class="w-full border border-gray-300 rounded-md px-4 py-3 text-sm focus:ring-2 focus:ring-green-500"
                            >

                            @error('quantity')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="md:col-span-2">
                            <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                <i class="fas fa-toggle-on text-green-600 text-sm"></i> Status
                            </label>

                            <select
                                wire:model.defer="status"
                                class="py-3 w-full rounded-md border border-gray-300 px-4 text-sm focus:ring-2 focus:ring-green-500"
                            >
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>

                            @error('status')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>


                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        <button type="submit" wire:loading.attr="disabled" class="btn-primary shadow-sm hover:shadow flex items-center gap-2">
                            
                            <span wire:loading.remove>
                                <i class="fas fa-save mr-2"></i>
                                Create Table Qr-Code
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
    

    <!--SweetAlert Delete Confirmations -->
    <script>
        document.addEventListener('livewire:init', () => {

            // SINGLE DELETE (unchanged)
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

            // ✅ BULK DELETE CONFIRM (THIS IS NEW)
            window.confirmBulkDelete = function () {
                Swal.fire({
                    title: "Delete selected Qr-Code?",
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

                        // 🔥 CALL YOUR EXISTING METHOD
                        Livewire.find(
                            document.querySelector('[wire\\:id]').getAttribute('wire:id')
                        ).call('deleteSelected');
                    }
                });
            };

        });
    </script>

    <!-- ✅ SweetAlert Delete Notifications -->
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


    <!-- ✅ SweetAlert Copy Staff Link Notifications -->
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
                // ✅ Fallback for insecure origins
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


    <!-- ✅ SweetAlert Table Qr-Code Created Notifications -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('table-qr-created', ({ message }) => {
                Swal.fire({
                    icon: 'success',
                    title: 'Table QR codes',
                    text: 'Table QR codes generated successfully.',
                });
            });
        });
    </script>

    <!-- ✅ SweetAlert Qr-code Status Changed Notifications -->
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
