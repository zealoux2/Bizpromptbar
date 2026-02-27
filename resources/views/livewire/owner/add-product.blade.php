<div class="p-0">
    <!-- Header -->
    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
        <div class="bg-[var(--mainColor)] rounded-full h-12 w-12 shadow flex items-center justify-center">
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
            <i class="fas fa-check-circle text[var(--mainColor)] text-lg"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Form -->
    <form wire:submit.prevent="save" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="bg-white py-5 shadow lg:col-span-2">
            <p class="border-b border-gray-300 px-5 pb-5 text-lg font-semibold">
                Add Product Form
            </p>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 p-5">
                <!-- Product Name -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 pl-1">
                        Product Name
                    </label>
                    <input wire:model.live="name" list="productTemplatesList" type="text" 
                        class="w-full border border-gray-300 capitalize rounded px-4 py-3 text-sm  transition-all duration-200"
                        placeholder="Select A Product">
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
                    <label class="text-sm font-medium text-gray-700 mb-2 pl-1">
                        Category
                    </label>
                    <select wire:model="category_id"
                        class="w-full border border-gray-300 capitalize rounded px-4 py-3 text-sm  transition-all duration-200"
                        @if($selectedTemplate) disabled @endif>

                        <option value="">Select Category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Cost Price -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 pl-1">
                        Cost Price
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                            {{ auth()->user()->currency ?? '$' }}
                        </span>

                        <input type="text" x-data
                            x-on:input="
                                let value = $event.target.value.replace(/,/g, '');
                                if(!isNaN(value) && value !== '') {
                                    $event.target.value = Number(value).toLocaleString();
                                    $wire.set('cost_price', value);
                                }
                            "
                            class="w-full border border-gray-300 rounded pl-10 pr-4 py-3 text-sm  transition-all duration-200"
                        >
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
                    <label class="text-sm font-medium text-gray-700 mb-2 pl-1">
                        Selling Price
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                            {{ auth()->user()->currency ?? '$' }}
                        </span>

                        <input type="text" x-data
                            x-on:input="
                                let value = $event.target.value.replace(/,/g, '');
                                if(!isNaN(value) && value !== '') {
                                    $event.target.value = Number(value).toLocaleString();
                                    $wire.set('price', value);
                                } else {
                                    $wire.set('price', '');
                                }
                            "
                            class="w-full border border-gray-300 rounded pl-10 pr-4 py-3 text-sm  transition-all duration-200"
                        >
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
                        <i class="fas fa-boxes text-[var(--mainColor)] text-sm"></i>
                        Quantity
                    </label>
                    <input wire:model="quantity" type="number" min="0" 
                        class="w-full border border-gray-300 rounded px-4 py-3 text-sm  transition-all duration-200"> 
                </div>-->

                
                <!-- Popularity -->
                <div class="">
                    <label class="text-sm font-medium text-gray-700 mb-2 pl-1">
                        Popularity
                    </label>
                    <select wire:model="popularity" 
                        class="w-full border border-gray-300 rounded px-4 py-3 text-sm  transition-all duration-200">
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
                    <label class="text-sm font-medium text-gray-700 mb-2 pl-1">
                        Status
                    </label>
                    <select wire:model="status" 
                        class="w-full border border-gray-300 rounded px-4 py-3 text-sm  transition-all duration-200">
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

            <!-- Submit Button -->
            <div class="flex pt-6 border-t border-gray-100 px-5">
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
        </div>

        <!-- Image Upload Section -->
        <div class="border-t border-gray-100 py-5 bg-white  shadow">
            <p class="border-b border-gray-300 px-5 pb-5 text-lg font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-image text-[var(--mainColor)] text-sm"></i>
                Product Image
            </p>
            
            <div class="space-y-3 p-5">
                <!-- Image Upload Box -->
                @if($selectedTemplate)
                    <!-- Show template image -->
                    <div class="flex justify-center items-center shadow rounded p-6">
                        <img src="{{ Storage::url($selectedTemplate->image_path) }}" class="size-auto object-cover rounded-lg">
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
                                class="bg-[var(--mainColor)] text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition-all duration-200">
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
                                class="text-[var(--mainColor)] text-sm hover:text-green-700 transition-colors">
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
            </div>
        </div>

    </form>

    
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
