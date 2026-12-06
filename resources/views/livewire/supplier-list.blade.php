<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Daftar Supplier') }}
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

                            <div>
                                @if (session()->has('message'))
                                    <div class="alert alert-success">{{ session('message') }}</div>
                                @endif

                                <div class="flex items-center justify-between p-3 mb-4">
                                    <div class="flex-grow">
                                        <!-- Search input -->
                                        <input wire:model="search" type="text"
                                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                            placeholder="Search Suppliers..." />
                                    </div>

                                    <div class="ml-4">
                                        <!-- Add Supplier button -->
                                        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">Create
                                            Supplier</a>
                                    </div>
                                </div>

                                @if ($suppliers->isEmpty() && $search == '')
                                    <p class="p-4 text-center">No data. <a href="{{ route('suppliers.create') }}"
                                            class="text-blue-600 hover:text-blue-800">Create a new supplier</a></p>
                                @else
                                    <div class="mt-4 mb-4">
                                        {{ $suppliers->links() }}
                                    </div>
                                    <div class="border rounded-lg scrollmenu">
                                        <table class="table text-sm w-full">
                                            <thead>
                                                <tr>
                                                    <th class="w-1/6"><a wire:click="sortBy('id')"
                                                            href="#">ID</a></th>
                                                    <th class="w-1/6"><a wire:click="sortBy('name')"
                                                            href="#">Name</a></th>
                                                    <th class="w-1/6"><a wire:click="sortBy('email')"
                                                            href="#">Email</a></th>
                                                    <th class="w-1/6"><a wire:click="sortBy('phone')"
                                                            href="#">Phone</a></th>
                                                    <th class="w-1/6"><a wire:click="sortBy('address')"
                                                            href="#">Address</a></th>
                                                    <th class="w-1/6">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($suppliers as $supplier)
                                                    <tr>
                                                        <td class="whitespace-no-wrap">{{ $supplier->id }}</td>
                                                        <td class="whitespace-no-wrap">{{ $supplier->name }}</td>
                                                        <td class="whitespace-no-wrap">{{ $supplier->email }}</td>
                                                        <td class="whitespace-no-wrap">{{ $supplier->phone }}</td>
                                                        <td class="whitespace-no-wrap">{{ $supplier->address }}</td>
                                                        <td class="text-center">
                                                            <a href="{{ route('suppliers.create', ['supplierId' => $supplier->id]) }}"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                <i class="fas fa-edit"></i>
                                                                <!-- Font Awesome edit icon -->
                                                            </a>
                                                            <a class="text-red-600 hover:text-red-800 ml-2 cursor-pointer"
                                                                wire:click.prevent="$emit('confirmDelete', {{ $supplier->id }}, { text: 'Supplier will be deleted permanently!', confirmButtonText: 'Delete!' }, 'deleteSupplier')">
                                                                <i class="fas fa-trash-alt"></i>
                                                                <!-- Font Awesome delete icon -->
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                        {{ $suppliers->links() }} <!-- Display pagination links -->
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-confirmation></x-confirmation>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Set focus on the search input field when the page loads
        document.getElementById("searchInput").focus();
    });
</script>
