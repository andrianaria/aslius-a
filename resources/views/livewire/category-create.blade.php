<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $isEditing ? 'Edit Category' : 'Create Category' }}
    </h2>
</x-slot>
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-6">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form wire:submit.prevent="store">
                                @csrf

                                <div class="mb-2">
                                    <label class="block font-medium text-sm text-gray-700 mb-2" for="name">Category
                                        Name</label>
                                    <input wire:model="name" type="text" id="name" name="name"
                                        class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md uppercase"
                                        required>
                                    @error('name')
                                        <span class="text-red-600">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-2">
                                    <label class="block font-medium text-sm text-gray-700 mb-2"
                                        for="slug">Slug</label>
                                    <input wire:model="slug" type="text" id="slug" name="slug"
                                        class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                        required>
                                </div>

                                <div class="mb-2">
                                    <label class="block font-medium text-sm text-gray-700 mb-2"
                                        for="remarks">Description</label>
                                    <textarea wire:model="remarks" id="remarks" name="remarks"
                                        class="form-input uppercase focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                                </div>

                                <div class="text-right">
                                    <a href="{{ route('master.category') }}" class="btn btn-secondary">Back</a>
                                    <button type="submit" class="btn-primary">
                                        {{ $isEditing ? 'Update Category' : 'Create Category' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
