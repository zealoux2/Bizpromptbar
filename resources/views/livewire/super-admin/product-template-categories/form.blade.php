<div>
    <form wire:submit.prevent="save">
        <input type="text" wire:model.defer="name" placeholder="Category Name" class="border p-2 rounded" />
        @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded mt-2">
            {{ $categoryId ? 'Update' : 'Create' }}
        </button>
    </form>
</div>