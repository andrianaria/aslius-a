<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Customer List') }}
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

                            @if ($customers->isEmpty() && $search == '')
                                <p class="p-4 text-center">No data available. <a href="{{ route('customers.create') }}"
                                        class="text-blue-600 hover:text-blue-800">Create a new customer</a></p>
                            @else
                                <div class="flex items-center justify-between p-3 mb-4">
                                    <div class="flex-grow">
                                        <!-- Search input -->
                                        <input id="searchInput" wire:model="search" type="text"
                                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                            placeholder="Search Customer..." />
                                    </div>

                                    <div class="ml-4">
                                        <!-- Add Customers button -->
                                        <a href="{{ route('customers.create') }}" class="btn btn-primary">
                                            Add Customer
                                        </a>
                                    </div>
                                </div>
                                <div class="mt-4 mb-4">
                                    {{ $customers->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table w-full uppercase">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <a wire:click="sortBy('customer_id')" href="#">Id</a>
                                                </th>
                                                <th>
                                                    <a wire:click="sortBy('name')" href="#">Name</a>
                                                </th>
                                                <th>
                                                    <a wire:click="sortBy('phone')" href="#">Phone</a>
                                                </th>
                                                <th class="fixed-width-300">
                                                    <a wire:click="sortBy('address')" href="#">Address</a>
                                                </th>
                                                <th>
                                                    <a wire:click="sortBy('email')" href="#">City</a>
                                                </th>
                                                <th>
                                                    Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($customers as $customer)
                                                <tr>
                                                    <td class="whitespace-no-wrap">{{ $customer->customer_id }}
                                                    </td>
                                                    <td class="whitespace-no-wrap uppercase">{{ $customer->name }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">{{ $customer->phone }}
                                                    </td>
                                                    <td class="wrap-text fixed-width-300">
                                                        {{ Str::limit($customer->address, 30, '...') }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">{{ $customer->city }}
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('customers.create', ['customerId' => $customer->id]) }}"
                                                            class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                            <i class="fas fa-edit"></i> <!-- Font Awesome edit icon -->
                                                        </a>
                                                        <a class="text-red-600 hover:text-red-800 ml-2 cursor-pointer"
                                                            wire:click.prevent="$emit('confirmDelete', {{ $customer->id }},
                                                            {text: 'The customer will be permanently deleted!',
                                                            confirmButtonText: 'Delete!',}, 'deleteCustomer')">
                                                            <i class="fas fa-trash-alt"></i>
                                                            <!-- Font Awesome delete icon -->
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $customers->links() }} <!-- Display pagination links -->
                                </div>
                            @endif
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
