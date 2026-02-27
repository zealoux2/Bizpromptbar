<div class="lg:ml-64 min-h-screen transition-all duration-300 bg-gradient-to-br from-gray-50 to-gray-100" 
     x-data="{ viewMode: 'grouped', showForm: false }" >
    
    @include('livewire.super-admin.header')
    <!-- Dashboard Content -->
    <main class="p-4 sm:p-6">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] bg-clip-text text-transparent">
                Product Templates
            </h1>
            
            <div class="flex items-center gap-4 w-full sm:w-auto">
                <!-- View Toggle -->
                <div class="flex items-center bg-white rounded-lg p-1 shadow">
                    <button @click="viewMode = 'grouped'" 
                            :class="{ 'bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] text-white': viewMode === 'grouped', 'text-gray-600': viewMode !== 'grouped' }"
                            class="px-4 py-2 rounded-md transition-all duration-300 text-sm font-medium">
                        Grouped View
                    </button>
                    <button @click="viewMode = 'list'" 
                            :class="{ 'bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] text-white': viewMode === 'list', 'text-gray-600': viewMode !== 'list' }"
                            class="px-4 py-2 rounded-md transition-all duration-300 text-sm font-medium">
                        List View
                    </button>
                </div>
                
                <!-- Add Button -->
                <button @click="showForm = true; $wire.create()"
                        class="bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] text-white px-6 py-2 rounded-lg hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Template
                </button>
            </div>
        </div>

        <!-- Table Section -->
        <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl overflow-hidden border border-gray-100">
            <!-- List View -->
            <div x-show="viewMode === 'list'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gradient-to-r from-[var(--mainColor)]/10 to-[var(--secColor)]/10">
                            <tr>
                                <th class="p-4 font-semibold text-gray-700">Image</th>
                                <th class="p-4 font-semibold text-gray-700">Name</th>
                                <th class="p-4 font-semibold text-gray-700">Category</th>
                                <th class="p-4 font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($templates as $template)
                                <tr class="border-t border-gray-100 hover:bg-gradient-to-r hover:from-[var(--mainColor)]/5 hover:to-[var(--secColor)]/5 transition-colors duration-200">
                                    <td class="p-4">
                                        @if($template->image_path)
                                            <div class="relative group">
                                                <img src="{{ asset('storage/'.$template->image_path) }}" 
                                                     class="h-14 w-14 object-cover rounded-xl shadow-md group-hover:shadow-xl transition-all duration-300">
                                                <div class="absolute inset-0 bg-gradient-to-r from-[var(--mainColor)]/20 to-[var(--secColor)]/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                            </div>
                                        @else
                                            <div class="h-14 w-14 bg-gradient-to-r from-gray-200 to-gray-300 rounded-xl flex items-center justify-center">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="p-4 font-medium text-gray-800">{{ $template->name }}</td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 bg-gradient-to-r from-[var(--mainColor)]/10 to-[var(--secColor)]/10 text-[var(--mainColor)] rounded-full text-sm">
                                            {{ $template->category->name }}
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <button @click="showForm = true; $wire.edit({{ $template->id }})" 
                                                    class="text-[var(--mainColor)] hover:text-[var(--secColor)] transition-colors duration-200 p-2 hover:bg-[var(--mainColor)]/10 rounded-lg">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                            <button wire:click="confirmDelete({{ $template->id }})" 
                                                    class="text-red-500 hover:text-red-600 transition-colors duration-200 p-2 hover:bg-red-50 rounded-lg">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                            <p class="text-gray-500 text-lg">No templates found.</p>
                                            <p class="text-gray-400">Get started by adding your first template.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Grouped View -->
            <div x-show="viewMode === 'grouped'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @php
                    $groupedTemplates = $templates->groupBy(function($template) {
                        return $template->category->name;
                    });
                @endphp
                
                <div class="space-y-6">
                    @foreach($groupedTemplates as $categoryName => $categoryTemplates)
                        <div x-data="{ open: false }" class="border-b border-gray-100 last:border-0">
                            
                            <!-- Accordion Header -->
                            <div @click="open = !open"
                                class="p-4 bg-gradient-to-r from-[var(--mainColor)]/5 to-[var(--secColor)]/5 cursor-pointer select-none">
                                <h3 class="text-lg font-semibold text-gray-800 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-1 h-6 bg-gradient-to-b from-[var(--mainColor)] to-[var(--secColor)] rounded-full"></span>
                                        {{ $categoryName }}
                                        <span class="text-sm text-gray-500 ml-2">({{ $categoryTemplates->count() }})</span>
                                    </div>
                                    <svg :class="{ 'rotate-180': open }"
                                        class="w-5 h-5 transition-transform duration-300"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </h3>
                            </div>

                            <!-- Accordion Content -->
                            <div x-show="open"
                                x-collapse
                                class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="p-4 font-semibold text-gray-700">Image</th>
                                            <th class="p-4 font-semibold text-gray-700">Name</th>
                                            <th class="p-4 font-semibold text-gray-700">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categoryTemplates as $template)
                                            <tr class="border-t border-gray-100 hover:bg-gray-50 transition-colors duration-200">
                                                <td class="p-4">
                                                    @if($template->image_path)
                                                        <img src="{{ asset('storage/'.$template->image_path) }}" class="h-12 w-12 object-cover rounded-lg">
                                                    @endif
                                                </td>
                                                <td class="p-4 font-medium">{{ $template->name }}</td>
                                                <td class="p-4">
                                                    <div class="flex items-center gap-3">
                                                        <button @click="showForm = true; $wire.edit({{ $template->id }})" class="text-[var(--mainColor)] hover:text-[var(--secColor)]">Edit</button>
                                                        <button wire:click="confirmDelete({{ $template->id }})" class="text-red-500 hover:text-red-600">Delete</button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>

    <!-- Enhanced Form Modal -->
    <div x-show="showForm" 
        x-cloak
        class="fixed inset-0 flex items-center justify-center z-50 p-4"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">

        
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="showForm = false"></div>

        <div class="relative bg-white w-full max-w-3xl rounded-lg shadow transform transition-all duration-300 scale-100"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95">


            <div class="max-h-[70vh] overflow-y-auto">

                <div wire:loading.flex wire:target="edit" class="justify-center items-center py-10">
                    <span class="text-gray-500">Loading...</span>
                </div>

                <div wire:loading.remove wire:target="edit">
                    <livewire:super-admin.product-templates.form :templateId="$editingId" :key="$editingId ?? 'create'" />
                </div>

            </div>
            
            <div class="p-4 border-t border-gray-200 flex justify-end gap-3">
                <button @click="showForm = false" 
                    class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-all duration-200 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cancel
                </button>
                
                <button type="submit" form="templateForm"
                    class="px-8 py-3 bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] text-white rounded-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 font-medium flex items-center gap-2 group">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                    </svg>
                    {{ $editingId ? 'Update' : 'Create' }} Template
                </button>
            </div>
        </div>
    </div>

    <!-- Enhanced Delete Confirmation Modal -->
    @if($confirmingDeleteId)
        <div class="fixed inset-0 flex items-center justify-center z-50 p-4"
             x-data="{ show: true }"
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <!-- Backdrop with blur -->
            <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="$wire.set('confirmingDeleteId', null)"></div>
            
            <!-- Modal Content -->
            <div class="relative bg-white/90 backdrop-blur-md w-full max-w-md rounded-2xl shadow-2xl transform transition-all duration-300 scale-100 text-center p-8"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                
                <!-- Warning Icon -->
                <div class="w-20 h-20 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Confirm Delete</h2>
                <p class="text-gray-600 mb-8">Are you sure you want to delete this template? This action cannot be undone.</p>
                
                <div class="flex justify-center gap-4">
                    <button wire:click="$set('confirmingDeleteId', null)" 
                            class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200 font-medium">
                        Cancel
                    </button>
                    <button wire:click="delete" 
                            class="px-6 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300 font-medium">
                        Delete Template
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>