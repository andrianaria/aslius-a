<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $isEditing ? 'Edit Customer' : 'Create New Customer' }}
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
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md uppercase"
                            required>
                    </div>

                    {{-- <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input wire:model="email" type="email" name="email" id="email"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            required>
                        @error('email')
                            <span class="text-red-600">{{ $message }}</span>
                        @enderror
                    </div> --}}
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input wire:model="phone" type="text" name="phone" id="phone"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="address" class="block font-medium text-sm text-gray-700 mb-2">Address</label>
                        <textarea wire:model="address" name="address" id="address"
                            class="form-textarea uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                    </div>

                    <div wire:ignore>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-2">Cities</label>
                        <select wire:model="city" id="city" name="city"
                            class=" w-full mt-1 focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text-sm border-gray-300 rounded-md">
                            <option value="">Select city</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->name }}">{{ strtoupper($city->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="postal_code" class="block font-medium text-sm text-gray-700 mb-2">Postal Code
                            (Optional)</label>
                        <input wire:model="postal_code" type="text" name="postal_code" id="postal_code"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md
                            ">
                    </div>
                    <div>
                        <label for="shipping_fee" class="block font-medium text-sm text-gray-700 mb-2">Default Shipping
                            Fee
                            (Optional)</label>
                        <input wire:model="shipping_fee" type="text" name="shipping_fee" id="shipping_fee"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                </div>

                <div class="border-t border-gray-300 my-6"></div>

                <div class="grid grid-cols-2 gap-4 mt-4" wire:ignore>
                    <div>
                        <label for="bank_name" class="block font-medium text-sm text-gray-700 mb-2">Bank Name
                            (Optional)</label>
                        <select wire:model="bank_name" id="bank_name" name="bank_name"
                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            <option value="">Select Bank Name</option>
                            @foreach ($bankList as $bank)
                                <option value="{{ $bank }}">{{ strtoupper($bank) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!--<div>
                        <label for="bank_branch" class="block text-sm font-medium text-gray-700 mb-2">Branch
                            (Optional)</label>
                        <input wire:model="bank_branch" type="text" name="bank_branch" id="bank_branch"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>-->
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="account_name" class="block text-sm font-medium text-gray-700 mb-2">Account Name
                        </label>
                        <input wire:model="account_name" type="text" name="account_name" id="account_name"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md uppercase">
                        @error('account_name')
                            <span class="text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="account_number" class="block text-sm font-medium text-gray-700 mb-2">Account Number
                        </label>
                        <input wire:model="account_number" type="text" name="account_number" id="account_number"
                            class="form-input mt-1 uppercase focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            required>
                        @error('account_number')
                            <span class="text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 text-right">
                    <a href="{{ route('master.customer') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">
                        {{ $isEditing ? 'Update Customer' : 'Create Customer' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<x-confirmation></x-confirmation>

<script>
    document.addEventListener('rollrock:ready', function() {
        $('#bank_name').select2().on('change', function() {
            @this.set('bank_name', $(this).val());
        });
        $('#city').select2().on('change', function() {
            @this.set('city', $(this).val());
        });
    });
</script>
