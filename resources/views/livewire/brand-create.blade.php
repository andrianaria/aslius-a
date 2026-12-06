<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $isEditing ? 'Edit Brand' : 'Create New Brand' }}
    </h2>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit.prevent="store">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Brand Name</label>
                    <input wire:model="name" type="text" name="name" id="name"
                        class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md uppercase"
                        required>
                </div>
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                    <input wire:model="slug" type="text" name="slug" id="slug"
                        class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                        required>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea wire:model="description" name="description" id="description"
                        class="form-textarea uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                </div>

                <div class="mt-4 text-right">
                    <a href="{{ route('master.brand') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">
                        {{ $isEditing ? 'Update Brand' : 'Create Brand' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
