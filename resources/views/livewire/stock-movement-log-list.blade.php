<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Stock Movement Log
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
                                <div class="mb-4">
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                </div>
                            @endif

                            <!-- Add your Livewire component here -->
                            {{-- <livewire:stock-list /> --}}

                            <div class="flex items-center justify-between p-3 mb-4 mt-8">
                                <div class="flex-grow">
                                    <!-- Search input -->
                                    <input id="searchInput" wire:model="search" type="text"
                                        class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                        placeholder="Find Log..." />
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 mb-4 mt-4">
                                {{-- <div class="flex justify-between"> --}}
                                    <!-- Start Date Filter -->
                                    <div class="w-1/2 mr-2">
                                        <label for="start_date" class="block text-sm font-medium text-gray-700">
                                            Start Date:</label>
                                        <input wire:model="startDate" type="date" id="start_date"
                                            class="form-input w-full rounded-md z">
                                    </div>

                                    <!-- End Date Filter -->
                                    <div class="w-1/2 mr-2">
                                        <label for="end_date" class="block text-sm font-medium text-gray-700">End Date:
                                        </label>
                                        <input wire:model="endDate" type="date" id="end_date"
                                            class="form-input w-full rounded-md">
                                    </div>

                                    <!-- Product Filter -->
                                    {{-- <div class="w-1/3" wire:ignore>
                                        <label for="selectedProduct"
                                            class="block text-sm font-medium text-gray-700">Product:</label>
                                        <select wire:model="selectedProduct" id="selectedProduct"
                                            class="form-select w-full rounded-md uppercase">
                                            <option value="">All</option>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}" class="uppercase">
                                                    {{ strtoupper($product->upc) }}
                                                    - {{ strtoupper($product->category->name) }} -
                                                    {{ strtoupper($product->brand->name) }}
                                                    -
                                                    {{ strtoupper($product->name) }}
                                                    ({{ strtoupper($product->color) }} -
                                                    {{ strtoupper($product->size) }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div> --}}
                                {{-- </div> --}}
                            </div>

                            @if (!$logs && $search == '')
                                <p class="p-4 text-center">No data available.</p>
                            @else
                                <div class="mt-4 mb-4">
                                    {{ $logs->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-sm uppercase">
                                        <thead>
                                            <tr>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Date</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Warehouse From</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Warehouse Destination</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    UPC</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Category</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Brand</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Description</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Color</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Size</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Quantity</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Status</th>
                                                <th
                                                    class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                                    Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($logs as $log)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-no-wrap">
                                                        {{ $log->created_at->format('Y-m-d') }}</td>
                                                    <td class="px-6 py-4 whitespace-no-wrap">
                                                        {{ $log->warehouse->name }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-no-wrap">
                                                        {{ $log->destinationWarehouse->name }}</td>
                                                    <td class="px-6 py-4 whitespace-no-wrap">
                                                        {{ $log->product->upc }}</td>
                                                    <td class="px-6 py-4 whitespace-no-wrap uppercase">
                                                        {{ $log->product->category->name }}</td>
                                                    <td class="px-6 py-4 whitespace-no-wrap uppercase">
                                                        {{ $log->product->brand->name }} </td>
                                                    <td class="px-6 py-4 whitespace-no-wrap uppercase">
                                                        {{ $log->product->name }}</td>
                                                    <td class="px-6 py-4 whitespace-no-wrap uppercase">
                                                        {{ $log->product->color }}</td>
                                                    <td class="px-6 py-4 whitespace-no-wrap uppercase">
                                                        {{ $log->product->size }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-no-wrap">{{ $log->quantity }}</td>
                                                    <td class="px-6 py-4 whitespace-no-wrap uppercase">
                                                        {{ $log->status }}</td>
                                                    <td class="px-6 py-4 whitespace-no-wrap">{{ $log->remarks }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    {{ $logs->links() }} <!-- Display pagination links -->
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('rollrock:ready', function() {
        $('#selectedProduct').select2();
        $('#selectedProduct').on('change', function() {
            @this.set('selectedProduct', $(this).val()); // Update the Livewire property
        });
    });
</script>
