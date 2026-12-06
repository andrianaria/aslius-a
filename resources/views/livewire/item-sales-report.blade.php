<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Sales Report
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
                                <button wire:click="download" class="btn btn-primary">Download Sales
                                    Report</button>
                            </div>
                            <div class="flex items-center justify-between p-4">
                                <div class="flex justify-between w-full">
                                    <div class="w-full">
                                        <label for="search"
                                            class="block text-sm font-medium text-gray-700">Search:</label>
                                        <input wire:model.defer="search" type="text" id="search"
                                            class="form-input w-full rounded-md">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-4">
                                <div class="flex justify-between w-full">
                                    <!-- Start Date Filter -->
                                    <div class="w-1/2 mr-2">
                                        <label for="start_date" class="block text-sm font-medium text-gray-700">
                                            Start Date:</label>
                                        <input wire:model.defer="startDate" type="date" id="start_date"
                                            class="form-input w-full rounded-md">
                                    </div>
                                    <!-- End Date Filter -->
                                    <div class="w-1/2 mr-2">
                                        <label for="end_date" class="block text-sm font-medium text-gray-700">End Date:
                                        </label>
                                        <input wire:model.defer="endDate" type="date" id="end_date"
                                            class="form-input w-full rounded-md">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-4 mb-2">
                                <div class="flex justify-between w-full" wire:ignore>

                                    <!-- Brand Filter -->
                                    <div class="w-1/2 mr-2" wire:ignore>
                                        <label for="brand_id" class="block text-sm font-medium text-gray-700">
                                            Brand:
                                        </label>
                                        <select wire:model.defer="brandId" id="brandId" wire:ignore
                                            class="form-select w-full rounded-md">
                                            <option value="">Select Brand</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id ?? $brand['id'] }}">
                                                    {{ strtoupper($brand->name ?? $brand['name']) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Event Filter -->
                                    <div class="w-1/2 mr-2" wire:ignore>
                                        <label for="event_id" class="block text-sm font-medium text-gray-700">
                                            Event:
                                        </label>
                                        <select wire:model.defer="eventId" id="event_id" wire:ignore
                                            class="form-select w-full rounded-md">
                                            <option value="">Select Event</option>
                                            @foreach ($events as $event)
                                                <option value="{{ $event->id ?? $event['id'] }}">
                                                    {{ strtoupper($event->name ?? $event['name']) }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end pr-4">
                                <button wire:click="applyFilter" class="btn btn-primary">Apply Filter</button>
                            </div>
                            <div wire:loading class="text-center">
                                Loading...
                            </div>
                            <div wire:loading.remove>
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
                                                    <th class="px-6 py-3 bg-gray-50">Order Date</th>
                                                    <th class="px-6 py-3 bg-gray-50">Sales Order ID</th>
                                                    <th class="px-6 py-3 bg-gray-50">Customer</th>
                                                    <th class="px-6 py-3 bg-gray-50">UPC</th>
                                                    <th class="px-6 py-3 bg-gray-50">Category</th>
                                                    <th class="px-6 py-3 bg-gray-50">Brand</th>
                                                    <th class="px-6 py-3 bg-gray-50">Description</th>
                                                    <th class="px-6 py-3 bg-gray-50">Color</th>
                                                    <th class="px-6 py-3 bg-gray-50">Size</th>
                                                    <th class="px-6 py-3 bg-gray-50">Qty</th>
                                                    <th class="px-6 py-3 bg-gray-50">Total Sales</th>
                                                </tr>
                                            </thead>
                                            <thead>
                                                <tr>
                                                    <th colspan="9" class="px-6 py-3 bg-gray-50"
                                                        style="text-align: right">Grand Total :</th>
                                                    <th class="px-6 py-3 bg-gray-50" style="text-align: right">
                                                        {{ number_format($grandTotalQty, 0, ',', '.') }}</th>
                                                    <th class="px-6 py-3 bg-gray-50" style="text-align: right">Rp.
                                                        {{ number_format($grandTotalAmount, 2, ',', '.') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($report as $item)
                                                    <tr>
                                                        <td class="px-6 py-4 uppercase wrap-text">
                                                            {{ $item->event }}</td>
                                                        <td class="px-6 py-4 uppercase wrap-text">
                                                            {{ \Carbon\Carbon::parse($item->order_date)->format('d M y') ?? 'N/A' }}
                                                        </td>
                                                        <td class="px-6 py-4 wrap-text">{{ $item->sales_order_number }}
                                                        </td>
                                                        <td class="px-6 py-4 uppercase wrap-text">
                                                            {{ $item->customer_name }}</td>
                                                        <td class="px-6 py-4 uppercase">{{ $item->upc }}</td>
                                                        <td class="px-6 py-4 uppercase wrap-text">{{ $item->category }}
                                                        </td>
                                                        <td class="px-6 py-4 uppercase wrap-text">{{ $item->brand }}
                                                        </td>
                                                        <td class="px-6 py-4 uppercase wrap-text">{{ $item->name }}
                                                        </td>
                                                        <td class="px-6 py-4 uppercase wrap-text">{{ $item->color }}
                                                        </td>
                                                        <td class="px-6 py-4 uppercase">{{ $item->size }}</td>
                                                        <td class="px-6 py-4 text-right">
                                                            {{ $item->quantity }}</td>
                                                        <td class="px-6 py-4 text-right">Rp.
                                                            {{ number_format($item->total_amount, 2, ',', '.') }}</td>
                                                    </tr>
                                                    {{-- @php
                                                        $grandTotalQty += $item->quantity;
                                                        $grandTotalAmount += $item->total_amount;
                                                    @endphp --}}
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
</div>

<script>
    document.addEventListener('rollrock:ready', function() {
        $('#brandId').select2();
        $('#brandId').on('change', function() {
            @this.set('brandId', $(this).val()); // Update the Livewire property
        });
        $('#event_id').select2();
        $('#event_id').on('change', function() {
            @this.set('eventId', $(this).val()); // Update the Livewire property
        });
    });
</script>
