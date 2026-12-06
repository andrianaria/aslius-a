<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Item Fulfilment Report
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
                            <!-- Filters -->
                            <div class="flex justify-end p-4 mt-4">
                                <button wire:click="download" class="btn btn-primary">Download Item Fulfilment
                                    Report</button>
                            </div>
                            <div class="flex items-center justify-between p-2">

                                <div class="flex justify-between w-full">
                                    <!-- Search Filter -->
                                    <div class="w-full">
                                        <label for="search"
                                            class="block text-sm font-medium text-gray-700">Search:</label>
                                        <input wire:model="search" type="text" id="search"
                                            class="form-input w-full rounded-md">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-2 mb-4">
                                <!-- Event Filter -->
                                <div class="w-1/2 mr-2" wire:ignore>
                                    <label for="event_id" class="block text-sm font-medium text-gray-700">
                                        Event:
                                    </label>
                                    <select wire:model="eventId" id="event_id" class="form-select w-full rounded-md">
                                        <option value="">Select Event</option>
                                        @foreach ($events as $event)
                                            <option value="{{ $event->id }}">{{ $event->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Customer Filter -->
                                <div class="w-1/2 mr-2" wire:ignore>
                                    <label for="customer_id" class="block text-sm font-medium text-gray-700">
                                        Customer:
                                    </label>
                                    <select wire:model="customerId" id="customer_id"
                                        class="form-select w-full rounded-md">
                                        <option value="">Select Customer</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ strtoupper($customer->name) }}
                                                ({{ $customer->phone }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Report Data -->
                            @if (!$report && $search == '')
                                <p class="p-4 text-center">No data.</p>
                            @else
                                <div class="mt-4 mb-4">
                                    {{ $report->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-sm w-full">
                                        <thead>
                                            <tr>
                                                <th class="px-6 py-3 bg-gray-50">Event</th>
                                                <th class="px-6 py-3 bg-gray-50">Sales Order Number</th>
                                                <th class="px-6 py-3 bg-gray-50">Customer</th>
                                                <th class="px-6 py-3 bg-gray-50">UPC</th>
                                                <th class="px-6 py-3 bg-gray-50">Category</th>
                                                <th class="px-6 py-3 bg-gray-50">Brand</th>
                                                <th class="px-6 py-3 bg-gray-50">Description</th>
                                                <th class="px-6 py-3 bg-gray-50">Color</th>
                                                <th class="px-6 py-3 bg-gray-50">Size</th>
                                                <th class="px-6 py-3 bg-gray-50">Unfulfilled Stock</th>
                                                {{-- <th class="px-6 py-3 bg-gray-50">Stock in Transit</th>
                                                <th class="px-6 py-3 bg-gray-50">Stock Needed</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($report as $item)
                                                <tr>
                                                    <td class="px-6 py-4 uppercase">{{ $item->event_name }}</td>
                                                    <td class="px-6 py-4">{{ $item->sales_order_number }}</td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->customer_name }}</td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->upc }}</td>
                                                    <td class="px-6 py-4 uppercase">
                                                        {{ $item->category_name }}</td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->brand_name }}</td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->product_name }}</td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->color }}</td>
                                                    <td class="px-6 py-4 uppercase"> {{ $item->size }}</td>
                                                    <td class="px-6 py-4 text-right">{{ $item->stock_not_fulfilled }}
                                                    </td>
                                                    {{-- <td class="px-6 py-4">{{ $item->stock_in_transit }}</td>
                                                    <td class="px-6 py-4">{{ $item->stock_need_to_purchase }}</td> --}}
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $report->links() }} <!-- Display pagination links -->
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
        $('#customer_id').select2();
        $('#customer_id').on('change', function() {
            @this.set('customerId', $(this).val()); // Update the Livewire property
            // @this.call('customerChanged'); // Trigger the Livewire method
        });
        $('#event_id').select2();
        $('#event_id').on('change', function() {
            @this.set('eventId', $(this).val()); // Update the Livewire property
        });

    });
</script>
