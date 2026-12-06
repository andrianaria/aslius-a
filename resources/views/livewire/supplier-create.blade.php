<!-- resources/views/livewire/supplier-create.blade.php -->

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $isEditing ? 'Update Supplier' : 'Create New Supplier' }}
    </h2>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
            <x-notification></x-notification>
            @if ($errors->any())
                <div class="alert alert-danger p-2 mb-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (session()->has('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif

            <form wire:submit.prevent="store">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block font-medium text-gray-700 text-sm mb-2">Name</label>
                        <input wire:model="name" type="text" name="name" id="name"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            required>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input wire:model="email" type="email" name="email" id="email"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            required>
                        @error('email')
                            <span class="text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input wire:model="phone" type="text" name="phone" id="phone"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>

                    <div>
                        <label for="address" class="block font-medium text-sm text-gray-700 mb-2">Address</label>
                        <textarea wire:model="address" name="address" id="address"
                            class="form-textarea mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                    </div>
                </div>

                <!-- Additional fields go here -->

                <div class="mt-4 text-right">
                    <a href="{{ route('master.suppliers') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">
                        {{ $isEditing ? 'Update Supplier' : 'Add Supplier' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-confirmation></x-confirmation>

<script>
    document.addEventListener('rollrock:ready', function() {
        // Initialize any necessary JavaScript components (e.g., date pickers, etc.)
    });
</script>
