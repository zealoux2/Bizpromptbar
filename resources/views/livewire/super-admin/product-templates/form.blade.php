<div class="relative" x-data="{ showNewCategory: false }">
    
    <div class="relative p-8">
        <!-- Header with Decorative Elements -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-1 h-8 bg-gradient-to-b from-[var(--mainColor)] to-[var(--secColor)] rounded-full"></div>
                <h2 class="text-3xl font-bold bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] bg-clip-text text-transparent">
                    {{ $templateId ? 'Edit Template' : 'Create New Template' }}
                </h2>
            </div>
            <p class="text-gray-500 ml-4">{{ $templateId ? 'Update your template details below' : 'Fill in the details to create a stunning template' }}</p>
        </div>

        <form wire:submit.prevent="save" class="space-y-6">
            <!-- Name Field - Futuristic Card Style -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] rounded opacity-0 group-hover:opacity-30 transition-opacity duration-300 blur"></div>
                <div class="relative bg-white rounded-xl p-6 shadow">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[var(--mainColor)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                             Name
                        </span>
                    </label>
                    <input type="text" wire:model.defer="name" 
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:border-[var(--mainColor)] focus:ring-2 focus:ring-[var(--mainColor)]/20 transition-all duration-200 outline-none"
                           placeholder="Enter template name...">
                    @error('name') 
                        <span class="absolute -bottom-5 left-0 text-red-500 text-xs flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">❌</svg>
                            {{ $message }}
                        </span> 
                    @enderror
                </div>
            </div>

            <!-- Category Section with New Category Toggle -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur"></div>
                <div class="relative bg-white rounded-xl p-6 shadow">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[var(--mainColor)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-5-5A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            Category
                        </span>
                    </label>
                    
                    <div class="flex gap-3 items-center">
                        <div class="flex-1 relative">
                            <select wire:model="category_id" 
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg appearance-none cursor-pointer focus:bg-white focus:border-[var(--mainColor)] focus:ring-2 focus:ring-[var(--mainColor)]/20 transition-all duration-200 outline-none">
                                <option value="" class="text-gray-400">-- Select a category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" class="py-2">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>

                        <button type="button" 
                                @click="showNewCategory = !showNewCategory" 
                                :class="{ 'from-[var(--mainColor)] to-[var(--secColor)] text-white' : showNewCategory, 'bg-gray-100 text-gray-700 hover:bg-gray-200' : !showNewCategory }"
                                class="px-4 py-3 rounded-lg font-medium transition-all duration-300 flex items-center gap-2 group bg-gradient-to-r">
                            <span x-show="!showNewCategory" class="flex items-center gap-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                New
                            </span>
                            <span x-show="showNewCategory" class="flex items-center gap-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Cancel
                            </span>
                        </button>
                    </div>
                    
                    @error('category_id') 
                        <span class="text-red-500 text-xs mt-1 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">❌</svg>
                            {{ $message }}
                        </span> 
                    @enderror

                    <!-- Inline new category input with animation -->
                    <div x-show="showNewCategory" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform -translate-y-2"
                         x-transition:enter-end="opacity-100 transform translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 transform translate-y-0"
                         x-transition:leave-end="opacity-0 transform -translate-y-2"
                         class="mt-4 p-4 bg-gradient-to-r from-[var(--mainColor)]/5 to-[var(--secColor)]/5 rounded-lg">
                        <label class="block text-xs font-medium text-gray-600 mb-2">New Category Name</label>
                        <div class="flex gap-2">
                            <input type="text" 
                                   wire:model.defer="newCategoryName" 
                                   placeholder="e.g., Electronics, Fashion..."
                                   class="flex-1 px-4 py-2.5 bg-white border border-gray-200 rounded-lg focus:border-[var(--mainColor)] focus:ring-2 focus:ring-[var(--mainColor)]/20 transition-all duration-200 outline-none">
                            <button type="button" 
                                    wire:click="addNewCategory" 
                                    class="px-6 py-2.5 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-lg hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300 font-medium flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description Field -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur"></div>
                <div class="relative bg-white rounded-xl p-6 shadow-lg">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[var(--mainColor)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                            Description
                        </span>
                    </label>
                    <textarea wire:model.defer="description" 
                              rows="4"
                              class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:border-[var(--mainColor)] focus:ring-2 focus:ring-[var(--mainColor)]/20 transition-all duration-200 outline-none resize-none"
                              placeholder="Describe your template..."></textarea>
                </div>
            </div>

            <!-- Image Upload with Preview -->
            <div class="group relative">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-[var(--mainColor)] to-[var(--secColor)] rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur"></div>
                <div class="relative bg-white rounded-xl p-6 shadow-lg">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[var(--mainColor)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Template Image
                        </span>
                    </label>
                    
                    <div class="mt-2 flex items-center gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <input type="file" 
                                       wire:model="image" 
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       accept="image/*">
                                <div class="w-full px-4 py-8 bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg text-center hover:border-[var(--mainColor)] transition-colors duration-200">
                                    <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                    <p class="text-sm text-gray-500">Click or drag to upload</p>
                                </div>
                            </div>
                        </div>

                        <!-- Image Preview -->
                        @if($existingImage && !$image)
                            <div class="relative group/preview">
                                <div class="w-24 h-24 rounded-lg overflow-hidden shadow-lg">
                                    <img src="{{ asset('storage/'.$existingImage) }}" 
                                         class="w-full h-full object-cover">
                                </div>
                                <div class="absolute -top-2 -right-2 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                        @endif

                        @if($image)
                            <div class="relative group/preview">
                                <div class="w-24 h-24 rounded-lg overflow-hidden shadow-lg ring-2 ring-[var(--mainColor)]">
                                    <img src="{{ $image->temporaryUrl() }}" 
                                         class="w-full h-full object-cover">
                                </div>
                                <button type="button" 
                                        wire:click="$set('image', null)"
                                        class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center shadow-lg hover:bg-red-600 transition-colors">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>