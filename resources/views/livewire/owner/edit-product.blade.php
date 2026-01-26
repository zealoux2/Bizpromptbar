<div class="max-w-4xl mx-auto p-4">
    <div class="bg-white rounded-xl shadow-soft p-4 md:p-6 border border-[var(--mainColor)] border-b-4">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
            <div class="p-2 bg-green-600 rounded-lg shadow">
                <i class="fas fa-plus text-white text-lg"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Edit {{$name}} {{$category}}</h2>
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
        <form wire:submit.prevent="updateProduct" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Product Name -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-tag text-green-600 text-sm"></i>
                        Product Name
                    </label>
                    <input wire:model.live="name" type="text" 
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200"
                        placeholder="e.g. Heineken Lager Beer">
                    @error('name') 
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
                        Category
                    </label>
                    
                    <div class="flex gap-2">
                        <select x-show="!showInput" wire:model="category" 
                            class="w-100 flex-1 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 overflow-hidden">
                            <option value="">Select Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>

                        <input x-show="showInput" wire:model="category" type="text" 
                            class="flex-1 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200" 
                            placeholder="Enter new category">

                        <button type="button" @click="showInput = !showInput"
                            class="px-4 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-all duration-200 shadow-sm hover:shadow">
                            <i x-show="!showInput" class="fas fa-plus"></i>
                            <i x-show="showInput" class="fas fa-times"></i>
                        </button>
                    </div>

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

                <!-- Popularity -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-boxes text-green-600 text-sm"></i>
                        Popularity
                    </label>
                    <select wire:model="popularity" 
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200">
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
                <div>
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
                    <div 
                        x-data="{ 
                            imagePreview: '{{ $existingImage ? asset('storage/' . $existingImage) : '' }}',
                            isDragging: false,
                            handleFile(event) {
                                const file = event.target.files[0] || event.dataTransfer.files[0];
                                if (file && file.type.startsWith('image/')) {
                                    const reader = new FileReader();
                                    reader.onload = e => this.imagePreview = e.target.result;
                                    reader.readAsDataURL(file);

                                    // Assign file to hidden Livewire input
                                    this.$refs.fileInput.files = event.target.files || event.dataTransfer.files;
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
                                this.handleFile(event);
                            },
                            removeImage() {
                                this.imagePreview = null;
                                this.$refs.fileInput.value = null;
                            }
                        }" 
                        @dragover="handleDragOver"
                        @dragleave="handleDragLeave"
                        @drop="handleDrop"
                        class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center transition-all duration-200 hover:border-green-400"
                        :class="{ 'border-green-400 bg-green-50': isDragging }"
                    >
                        <!-- Hidden Livewire file input -->
                        <input type="file" wire:model="image" accept="image/*" class="hidden" x-ref="fileInput" @change="handleFile($event)">

                        <!-- Default Upload -->
                        <div x-show="!imagePreview" class="space-y-3">
                            <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Upload product image</p>
                                <p class="text-xs text-gray-500 mt-1">PNG, JPG, WEBP up to 5MB</p>
                            </div>
                            <button type="button" @click="$refs.fileInput.click()" 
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
                            <p class="text-sm text-gray-600">Current Image Preview</p>
                            <button type="button" @click="$refs.fileInput.click()" 
                                class="text-green-600 text-sm hover:text-green-700 transition-colors">
                                Change Image
                            </button>
                        </div>
                    </div>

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
                <button type="submit" wire:loading.attr="disabled" class="btn-primary shadow-sm hover:shadow flex items-center gap-2">
                    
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
</div>


<!-- ✅ SweetAlert Staff Added Notifications -->
<script>
    window.addEventListener('product-updated', event => {
        Swal.fire({
            title: 'Success!',
            text: event.detail.message,
            icon: 'success',
            confirmButtonText: 'Okay',
            confirmButtonColor: '#10B981',
            backdrop: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to a new page
                window.location.href = '/product_details';
            }
        });
    });
</script>
