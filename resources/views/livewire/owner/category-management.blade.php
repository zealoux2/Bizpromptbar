<div>
    <!-- Header Section -->
    <div class="mt-6 px-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-[#78350F] rounded-lg shadow-md">
                    <i class="fas fa-tags text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Product Category Management
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Organize and manage your product categories
                    </p>
                </div>
            </div>

            <flux:tooltip content="You can create, edit and delete products categories from this section." position="right" class="hidden md:block">
                <flux:button icon="information-circle" icon:variant="outline" />
            </flux:tooltip>

            <flux:heading class="flex items-center gap-2 md:hidden">
                <flux:tooltip toggleable>
                    <flux:button icon="information-circle" size="sm" variant="ghost" />

                    <flux:tooltip.content class="max-w-[20rem] space-y-2"  position="bottom">
                        <p>
                            You can create, edit and delete products categories from this section.
                        </p>
                    </flux:tooltip.content>
                </flux:tooltip>
            </flux:heading>
        </div>
    </div>

    <!-- Main Content -->
    <div x-data="{ adding: false }" class="p-6 min-h-screen">
        <!-- Card Container -->
        <div class="max-w-6xl mx-auto">
            <!-- Header Card -->
            <div class="card bg-white rounded-xl shadow-soft p-6 mb-6 border border-gray-100">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Product Categories</h2>
                        <p class="text-gray-500 text-sm mt-1">
                            {{ $categories->count() }} categories in your catalog
                        </p>
                    </div>

                    <button 
                        @click="adding = !adding" 
                        class="flex items-center gap-2 btn-primary rounded-xl transition-all duration-300 shadow hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-plus"></i> 
                        <span>Add New Category</span>
                    </button>
                </div>
            </div>

            <!-- Add Category Card -->
            <div x-show="adding" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform -translate-y-2"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform -translate-y-2" 
                class="mb-6 bg-white border border-primary-200 p-5 rounded-xl shadow-card">
                <h3 class="font-medium text-gray-700 mb-3 flex items-center gap-2">
                    <i class="fas fa-plus-circle text-primary-500"></i>
                    Add New Category
                </h3>
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="flex-1">
                        <input type="text" wire:model.defer="newCategory"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200"
                            placeholder="Enter category name (e.g: Beer, Whisky, Red wine, Soft Drinks etc)" />
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="addCategory"
                                class="btn-primary rounded-lg hover:from-success-600 hover:to-success-700 transition-all duration-300 shadow-md flex items-center gap-2">
                            <i class="fa-solid fa-check"></i>
                            <span>Save</span>
                        </button>
                        <button @click="adding = false"
                                class="bg-gray-100 text-red-700 px-5 py-3 rounded-lg border hover:bg-gray-200 transition-all duration-300 flex items-center gap-2">
                            <i class="fa-solid fa-times"></i>
                            <span>Cancel</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Flash Message -->
            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-gradient-to-r from-success-50 to-success-100 border border-success-200 text-success-700 flex items-center gap-3 shadow-card">
                    <i class="fas fa-check-circle text-success-500 text-lg"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Categories List Card -->
            <div class="bg-white rounded-xl shadow-soft overflow-hidden border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="font-semibold text-gray-700 flex items-center gap-2">
                        <i class="fas fa-list text-primary-500"></i>
                        All Categories
                    </h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-semibold">
                            <tr>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">#</th>
                                <th class="px-6 py-4 text-left font-medium text-gray-500">Category Name</th>
                                <th class="px-6 py-4 text-right font-medium text-gray-500">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($categories as $index => $category)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 text-gray-500 font-medium">{{ $index + 1 }}</td>

                                    <td class="px-6 py-4">
                                        @if ($editingCategoryId === $category->id)
                                            <input type="text" wire:model.defer="editingName"
                                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                                        @else
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-primary-100 flex items-center justify-center">
                                                    <i class="fas fa-tag text-primary-600 text-xs"></i>
                                                </div>
                                                <span class="font-medium text-gray-800">{{ $category->name }}</span>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            @if ($editingCategoryId === $category->id)
                                                <button wire:click="updateCategory"
                                                    class="bg-success-500 text-white px-4 py-2 rounded-lg hover:bg-success-600 transition-colors duration-200 font-medium text-sm flex items-center gap-2">
                                                    <i class="fa-solid fa-check text-xs"></i>
                                                    Save
                                                </button>
                                                <button wire:click="$set('editingCategoryId', null)"
                                                    class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors duration-200 font-medium text-sm flex items-center gap-2">
                                                    <i class="fa-solid fa-times text-xs"></i>
                                                    Cancel
                                                </button>
                                            @else
                                                <button wire:click="editCategory({{ $category->id }})"
                                                    class="text-primary-600 hover:text-primary-800 font-medium p-2 hover:bg-primary-50 rounded-lg transition-colors duration-200"
                                                    title="Edit category">
                                                    <i class="fa-solid fa-pen text-sm"></i>
                                                </button>
                                                <button wire:click="deleteCategory({{ $category->id }})"
                                                    class="text-red-500 hover:text-red-700 font-medium p-2 hover:bg-red-50 rounded-lg transition-colors duration-200"
                                                    title="Delete category">
                                                    <i class="fa-solid fa-trash text-sm"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400 py-4">
                                            <i class="fas fa-inbox text-4xl mb-3"></i>
                                            <p class="font-medium">No categories found</p>
                                            <p class="text-sm mt-1">Click "Add New Category" to create your first category</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>