<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $isEditing ? 'Edit User' : 'Create New User' }}
    </h2>
</x-slot>
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-6">
                            <x-notification></x-notification>
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form wire:submit.prevent="addTeamMember">
                                @csrf
                                <div class="mt-4">
                                    <label for="username"
                                        class="block font-medium text-sm text-gray-700 mb-2">Username:</label>
                                    <input {{ $isEditing ? 'readonly' : '' }} type="text" wire:model="username"
                                        class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('username')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-4">
                                    <label for="name"
                                        class="block font-medium text-sm text-gray-700 mb-2">Name:</label>
                                    <input type="text" wire:model="name"
                                        class="form- uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-4">
                                    <label for="email"
                                        class="block font-medium text-sm text-gray-700 mb-2">Email:</label>
                                    <input type="text" wire:model="email"
                                        class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-4">
                                    <label for="phone_number" class="block font-medium text-sm text-gray-700 mb-2">Phone
                                        Number:</label>
                                    <input type="text" wire:model="phone_number"
                                        class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('phone_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-4">
                                    <label for="password"
                                        class="block font-medium text-sm text-gray-700 mb-2">Password:</label>
                                    <input type="password" wire:model="password"
                                        class="form-input mt-1 focus:ring-blue-500
                                        focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-4">
                                    <label for="role_id"
                                        class="block font-medium text-sm text-gray-700 mb-2">Role:</label>
                                    <select wire:model="role_id"
                                        class="form-input uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                        <option value="">Select a role</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('role_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-4">
                                    <label for="isMasterAdmin" class="block font-medium text-sm text-gray-700 mb-2">Is
                                        Master Admin:</label>

                                    <div
                                        class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                                        <input {{ $isMasterAdmin ? 'checked' : '' }} type="checkbox" name="toggle"
                                            id="toggle"
                                            class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"
                                            wire:click.prevent="$emit('toggleMaster')" />
                                        <label for="toggle"
                                            class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                                    </div>

                                    @error('isMasterAdmin')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-4 text-right">
                                    <a href="{{ route('master.user') }}" class="btn btn-secondary mr-2">Back</a>
                                    <button type="submit" class="btn btn-primary">
                                        {{ $isEditing ? 'Update User' : 'Add User' }}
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
