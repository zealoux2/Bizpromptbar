<div class="space-y-8" x-data="{ openModal: false }" x-cloak>
    <!-- Header Section -->
    <div class="mt-6 px-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-[#78350F] rounded-lg shadow-md">
                    <i class="fas fa-tags text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Staff Management
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Manage your bar staff, assign roles and monitor activity.
                    </p>
                </div>
            </div>

            
            {{-- 🔘 Button to open modal --}}
            <button @click="openModal = true"
                class="btn-primary rounded-xl shadow-sm flex items-center gap-2">
                <i class="fas fa-user-plus"></i>
                Add Staff
            </button>
        </div>
    </div>

    {{-- ✅ Summary Section --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Staff Card -->
        <div class="bg-white rounded-xl shadow-soft p-4 border border-l-4 border-[var(--mainColor)]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Staff</p>
                    <p class="text-3xl font-bold text-[var(--mainColor)] mt-2">{{ $totalStaff }}</p>
                    <p class="text-xs text-gray-400 mt-1">All staff members</p>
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
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Active Staff</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $activeStaff }}</p>
                    <p class="text-xs text-gray-400 mt-1">Currently working</p>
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
                    <p class="text-3xl font-bold text-red-600 mt-2">{{ $inactiveStaff }}</p>
                    <p class="text-xs text-gray-400 mt-1">Not available</p>
                </div>
                <div class="p-3 bg-red-50 rounded-xl">
                    <i class="fas fa-user-times text-red-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div>
        {{-- ✅ Staff Table --}}
        <div class="bg-white rounded-xl shadow-soft p-4 md:p-6 border border-[var(--mainColor)] border-b-4">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-[var(--secColor)] rounded-lg shadow">
                        <i class="fas fa-users text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Staff Members</h2>
                        <p class="text-gray-500 text-sm mt-1">Manage your team members and their access</p>
                    </div>
                </div>
                <div class="text-sm text-gray-500">
                    {{ $staffList->count() }} of {{ $totalStaff }} staff members
                </div>
            </div>

            <div class="overflow-x-auto rounded-xl border border-gray-200">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 text-left font-medium">Staff Member</th>
                            <th class="px-6 py-4 text-left font-medium">Login ID</th>
                            <th class="px-6 py-4 text-left font-medium">Role</th>
                            <th class="px-6 py-4 text-left font-medium">Contact</th>
                            <th class="px-6 py-4 text-left font-medium">Status</th>
                            <!-- <th class="px-6 py-4 text-left font-medium">Access</th> -->
                            <th class="px-6 py-4 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray- text-xs">
                        @forelse ($staffList as $staff)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-user text-green-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $staff->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $staff->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-xs font-medium">
                                        {{ $staff->loginid }}
                                    </span>
                                </td> 

                                <td class="px-6 py-4">
                                    <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-medium">
                                        {{ $staff->role }}
                                    </span>
                                    @if($staff->assigned_table)
                                        <p class="text-xs text-gray-500 mt-1">Table: {{ $staff->assigned_table }}</p>
                                    @endif
                                </td> 

                                <td class="px-6 py-4">
                                    @if($staff->phone_number)
                                        <div class="flex items-center gap-2 text-gray-600">
                                            <i class="fas fa-phone text-gray-400 text-xs"></i>
                                            {{ $staff->phone_number }}
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs">Not provided</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full {{ $staff->status === 'active' ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $staff->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ ucfirst($staff->status) }}
                                        </span>
                                    </div>
                                </td>

                                <!-- <td class="py-4 px-2 flex items-center justify-center">
                                    <div class="gap-3">
                                        <a href="{{ asset($staff->qr_code) }}" target="_blank">
                                            <img src="{{ asset($staff->qr_code) }}" alt="QR Code" class="size-8 rounded object-contain hover:size-10 hover:border hover:border-green-300 mx-auto"/>
                                        </a>

                                        <button 
                                            onclick="copyLink('{{ $staff->link }}')" 
                                            class="text-gray-600 hover:text-green-600 text-xs cursor-pointer pt-2"
                                            title="Copy link to clipboard"
                                        >
                                            <i class="fas fa-link"></i> Copy Link
                                        </button>
                                    </div>
                                </td> -->

                                <td class="px-6 py-4 text-right" x-data="{ open: false }">
                                    <button @click="open = !open" class="p-2 rounded-lg hover:bg-gray-200 transition cursor-pointer">
                                        <i class="fas fa-ellipsis-v text-gray-600"></i>
                                    </button>

                                    <div x-show="open" @click.outside="open = false" x-transition class="absolute right-6 mt-2 mb-6 w-44 bg-white border border-gray-200 rounded-xl shadow-lg z-50">
                                        
                                        <button wire:click="editStaff({{ $staff->id }})" class="w-full px-4 py-2 text-left text-sm hover:bg-gray-100 flex items-center gap-2">
                                            <i class="fas fa-edit text-blue-600"></i>
                                            Edit
                                        </button>

                                        <!-- Activate / Deactivate -->
                                        <button wire:click="toggleStatus({{ $staff->id }})" class="w-full px-4 py-2 text-left text-sm hover:bg-gray-100 flex items-center gap-2">
                                            <i class="fas {{ $staff->status === 'active' ? 'fa-user-slash text-red-600' : 'fa-user-check text-green-600' }}"></i>
                                            {{ $staff->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>

                                        <!-- Divider -->
                                        <div class="border-t my-1"></div>

                                        <!-- Delete -->
                                        <button onclick="confirmDeleteStaff({{ $staff->id }})" class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 flex items-center gap-2" >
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
            </div>
        </div>

        {{-- 🧩 Add Staff Modal --}}
        <div x-show="openModal" x-on:open-staff-modal.window="openModal = true"
            x-transition.opacity.duration.300ms
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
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
                    <form wire:submit.prevent="{{ $isEditing ? 'updateStaff' : 'addStaff' }}" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                    <i class="fas fa-user text-green-600 text-sm"></i> Full Name
                                </label>
                                <input type="text" wire:model="name"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500" required>
                                @error('name')
                                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p> 
                                @enderror
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                    <i class="fas fa-envelope text-green-600 text-sm"></i> Email
                                </label>
                                <input type="email" wire:model="email"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500" required>
                                @error('email')
                                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p> 
                                @enderror
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                    <i class="fas fa-phone text-green-600 text-sm"></i> Phone
                                </label>
                                <input type="text" wire:model="phone_number"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500" required>
                                @error('phone_number')
                                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p> 
                                @enderror
                            </div>

                            <!-- Category -->
                            <div x-data="{ showInput: false }">
                                <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                                    <i class="fas fa-folder text-green-600 text-sm"></i>
                                    Staff Role
                                </label>
                                
                                <div class="flex gap-2">
                                    <select x-show="!showInput" wire:model="role" 
                                        class="flex-1 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200" required>
                                        <option value="">Select Staff Role</option>
                                        @foreach ($staffcategories as $cat)
                                            <option value="{{ $cat }}">{{ $cat }}</option>
                                        @endforeach
                                    </select>

                                    <input x-show="showInput" wire:model="role" type="text" 
                                        class="flex-1 border border-gray-300 rounded-xl px-4 py-3 text-sm" 
                                        placeholder="Enter new Staff Role">

                                    <button type="button" @click="showInput = !showInput"
                                        class="px-4 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-all duration-200 shadow-sm hover:shadow">
                                        <i x-show="!showInput" class="fas fa-plus"></i>
                                        <i x-show="showInput" class="fas fa-times"></i>
                                    </button>
                                </div>

                                @error('role') 
                                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </p> 
                                @enderror
                            </div>
                        </div>


                        <div class="flex justify-end pt-4 border-t border-gray-100">
                            <button type="submit" wire:loading.attr="disabled" class="btn-primary shadow-sm hover:shadow flex items-center gap-2">
                                
                                <span wire:loading.remove>
                                    <i class="fas fa-save mr-2"></i>
                                    Save Staff Member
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
    </div>



    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-staff-modal', () => {
                document.querySelector('[x-data]').__x.$data.openModal = true;
            });
    
            Livewire.on('staff-updated', ({ message }) => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: message,
                    showConfirmButton: false,
                    timer: 1500
                });
            });
        });
    </script>
    

    <!-- ✅ SweetAlert Delete Staff Notifications -->
    <script>
        function confirmDeleteStaff(id) {
            Swal.fire({
                title: "Delete staff?",
                text: "This action cannot be undone.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('delete-staff', { id });
                }
            });
        }

        
        document.addEventListener('livewire:init', () => {
            Livewire.on('staff-deleted', ({ message }) => {
                Swal.fire({
                    icon: 'success',
                    title: message,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    timer: 2000,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
            });
        });
    </script>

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

    <!-- ✅ SweetAlert Staff Added Notifications -->
    <script>
        window.addEventListener('staff-added', event => {
            Swal.fire({
                title: 'Success!',
                text: event.detail.message,
                icon: 'success',
                confirmButtonText: 'Okay',
                confirmButtonColor: '#10B981', // Tailwind green-500
                backdrop: true
            });
        });
    </script>
          
    
    <!-- ✅ SweetAlert Staff Status Changed Notifications -->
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