<div class="max-w-4xl mx-auto p-4 md:p-6">
    <div class="bg-white rounded-xl shadow-soft p-5 md:p-8 border border-[var(--mainColor)] border-b-4">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
            <div class="bg-green-600 rounded-full h-12 w-12 shadow flex items-center justify-center">
                <i class="fas fa-plus text-white text-lg"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Add New Product</h2>
                <p class="text-gray-500 text-sm mt-1">Fill in the details to add a new product to your inventory</p>
            </div>
        </div>

        <!-- Success Message -->
        @if (session()->has('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center gap-3">
                <i class="fas fa-check-circle text-green-500 text-lg"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Form -->
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Product Name -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-tag text-green-600 text-sm"></i>
                        Product Name
                    </label>
                    <input wire:model.live="name" list="productTemplatesList" type="text" 
                        class="w-full border border-gray-300 capitalize rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200"
                        placeholder="e.g. Heineken Lager Beer">
                    <datalist id="productTemplatesList">
                        @foreach($productTemplates as $template)
                            <option value="{{ $template->name }}">
                        @endforeach
                    </datalist>
                    @error('name')
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p> 
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-folder text-green-600 text-sm"></i>
                        Category
                    </label>
                    <input wire:model="category" type="text" 
                        class="w-full border border-gray-300 capitalize rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200" 
                        placeholder="Enter category" @if(!$showUploadField) readonly @endif>
                    @error('category')
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p> 
                    @enderror
                </div>

                <!-- Cost Price -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-money-bill-wave text-green-600 text-sm"></i>
                        Cost Price
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">{{ auth()->user()->currency ?? '$' }}</span>
                        <input wire:model="cost_price" type="number" step="0.01" 
                            class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                    </div>
                    @error('cost_price') 
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p> 
                    @enderror
                </div>

                <!-- Selling Price -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-tag text-green-600 text-sm"></i>
                        Selling Price
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">{{ auth()->user()->currency ?? '$' }}</span>
                        <input wire:model="price" type="number" step="0.01" 
                            class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                    </div>
                    @error('price') 
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p> 
                    @enderror
                </div>

                <!-- Quantity -->
                <!-- <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-boxes text-green-600 text-sm"></i>
                        Quantity
                    </label>
                    <input wire:model="quantity" type="number" min="0" 
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200"> 
                </div>-->

                
                <!-- Popularity -->
                <div class="">
                    <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-circle text-green-600 text-sm"></i>
                        Popularity
                    </label>
                    <select wire:model="popularity" 
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                        <option>Select Drink Popularity</option>
                        <option value="high">High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                    </select>
                    @error('popularity') 
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p> 
                    @enderror
                </div>

                <!-- Status -->
                <div class="">
                    <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-circle text-green-600 text-sm"></i>
                        Status
                    </label>
                    <select wire:model="status" 
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>
                    </select>
                    @error('status') 
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p> 
                    @enderror
                </div>
            </div>

            <!-- Image Upload Section -->
            <div class="border-t border-gray-100 pt-6">
                <label class="text-sm font-medium text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-image text-green-600 text-sm"></i>
                    Product Image
                </label>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Image Upload Box -->
                    @if($selectedTemplate)
                        <!-- Show template image -->
                        <div class="flex justify-center items-center border-2 border-gray-300 rounded-xl p-6 bg-gray-50">
                            <img src="{{ Storage::url($selectedTemplate->image_path) }}" class="w-32 h-32 object-cover rounded-lg">
                        </div>

                    @else
                        <div x-data="{ 
                            imagePreview: null,
                            isDragging: false,
                            handleFileSelect(event) {
                                const file = event.target.files[0] || event.dataTransfer.files[0];
                                if (file && file.type.startsWith('image/')) {
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        this.imagePreview = e.target.result;
                                        // You might want to set the file to your Livewire model here
                                        @this.upload('image', file, 
                                            (uploadedFilename) => { console.log('Upload complete:', uploadedFilename); },
                                            (error) => { console.error('Upload failed:', error); }
                                        );
                                    };
                                    reader.readAsDataURL(file);
                                }
                            },
                            handleDragOver(event) {
                                event.preventDefault();
                                this.isDragging = true;
                            },
                            handleDragLeave(event) {
                                event.preventDefault();
                                this.isDragging = false;
                            },
                            handleDrop(event) {
                                event.preventDefault();
                                this.isDragging = false;
                                this.handleFileSelect(event);
                            },
                            removeImage() {
                                this.imagePreview = null;
                                // @this.set('image', null);
                            }
                        }" 
                        @dragover="handleDragOver"
                        @dragleave="handleDragLeave"
                        @drop="handleDrop"
                        class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center transition-all duration-200 hover:border-green-400"
                        :class="{ 'border-green-400 bg-green-50': isDragging }">
                            
                            <div x-show="!imagePreview" class="space-y-3">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Upload product image</p>
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG, WEBP up to 5MB</p>
                                </div>
                                <input type="file" @change="handleFileSelect" accept="image/*" class="hidden" id="fileInput">
                                <button type="button" onclick="document.getElementById('fileInput').click()" 
                                    class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition-all duration-200">
                                    Choose File
                                </button>
                                <p class="text-xs text-gray-500">or drag and drop</p>
                            </div>

                            <!-- Image Preview -->
                            <div x-show="imagePreview" class="space-y-3">
                                <div class="relative inline-block">
                                    <img :src="imagePreview" alt="Preview" class="w-32 h-32 object-cover rounded-lg shadow-sm mx-auto">
                                    <button type="button" @click="removeImage" 
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition-colors">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <p class="text-sm text-gray-600">Image preview</p>
                                <button type="button" onclick="document.getElementById('fileInput').click()" 
                                    class="text-green-600 text-sm hover:text-green-700 transition-colors">
                                    Change Image
                                </button>
                            </div>
                            @error('image')
                                <p class="text-red-500 text-sm mt-2 flex items-center justify-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p> 
                            @enderror
                        </div>
                        
                    @endif

                    <!-- Image Guidelines -->
                    <div class="bg-gray-50 rounded-xl p-5">
                        <h4 class="font-medium text-gray-700 mb-3 flex items-center gap-2">
                            <i class="fas fa-info-circle text-green-600"></i>
                            Image Guidelines
                        </h4>
                        <ul class="text-sm text-gray-600 space-y-2">
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 text-xs mt-1"></i>
                                Use high-quality, clear images
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 text-xs mt-1"></i>
                                Recommended size: 500x500px
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 text-xs mt-1"></i>
                                Supported formats: JPG, PNG, WEBP
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 text-xs mt-1"></i>
                                Max file size: 5MB
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-green-500 text-xs mt-1"></i>
                                Show product from multiple angles
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-6 border-t border-gray-100">
                <button type="submit" wire:loading.attr="disabled"
                wire:loading.class="opacity-50 cursor-not-allowed" class="btn-primary shadow-sm hover:shadow flex items-center gap-2">
                    
                    <span wire:loading.remove>
                        <i class="fas fa-save mr-2"></i>
                        Save Product
                    </span>

                    <span wire:loading>
                        <i class="fas fa-spinner fa-spin mr-2"></i>
                        Processing...
                    </span>
                </button>
            </div>
        </form>
    </div>

    
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('show-duplicate-error', ({ message }) => {
                Swal.fire({
                    icon: 'error',
                    title: 'Duplicate Product',
                    text: 'A product with this name already exists in your inventory.',
                });
            });
        });
    </script>

    
    @if (session()->has('product_added'))
        <script>
            Swal.fire({
                icon: "success",
                timerProgressBar: true,
                title: "{{ session('product_added') }}",
                showConfirmButton: false,
                timer: 2000, 
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
        </script>
    @endif
        
    
    
</div>
