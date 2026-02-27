<div>
    <button wire:click="create" class="bg-green-500 text-white px-4 py-2 rounded mb-4">Add Category</button>

    <table class="w-full table-auto border">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Name</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
            <tr>
                <td class="border px-4 py-2">{{ $category->id }}</td>
                <td class="border px-4 py-2">{{ $category->name }}</td>
                <td class="border px-4 py-2">
                    <button wire:click="edit({{ $category->id }})" class="bg-yellow-400 px-2 py-1 rounded">Edit</button>
                    <button wire:click="confirmDelete({{ $category->id }})" class="bg-red-500 px-2 py-1 rounded">Delete</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $categories->links() }}

    @if($showFormModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="bg-white p-6 rounded shadow">
                @livewire('super-admin.product-template-categories.form', ['categoryId' => $editingId], key($editingId))
                <button wire:click="$set('showFormModal', false)" class="mt-2 px-4 py-2 bg-gray-500 text-white rounded">Close</button>
            </div>
        </div>
    @endif

    @if($confirmingDeleteId)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="bg-white p-6 rounded shadow">
                <p>Are you sure you want to delete this category?</p>
                <button wire:click="delete" class="bg-red-500 px-4 py-2 rounded text-white">Yes, Delete</button>
                <button wire:click="$set('confirmingDeleteId', null)" class="bg-gray-500 px-4 py-2 rounded text-white">Cancel</button>
            </div>
        </div>
    @endif
</div>