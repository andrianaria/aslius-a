<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Deposit Transactions Report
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
                                <button wire:click="download" class="btn btn-primary">Download
                                    Deposit Transactions Report</button>
                            </div>
                            <div class="flex items-center justify-between p-2">
                                <!-- Search Filter -->
                                <div class="flex justify-between w-full">
                                    <div class="w-full mr-2">
                                        <label for="search" class="block text-sm font-medium text-gray-700">Search:</label>
                                        <input wire:model="search" type="text" id="search" class="form-input w-full rounded-md">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-2 ">
                                <div class="flex justify-between w-full">
                                    <!-- Start Date Filter -->
                                    <div class="w-1/2 mr-2">
                                        <label for="start_date" class="block text-sm font-medium text-gray-700">
                                            Start Date:</label>
                                        <input wire:model="startDate" type="date" id="start_date" class="form-input w-full rounded-md">
                                    </div>

                                    <!-- End Date Filter -->
                                    <div class="w-1/2 mr-2">
                                        <label for="end_date" class="block text-sm font-medium text-gray-700">End Date:
                                        </label>
                                        <input wire:model="endDate" type="date" id="end_date" class="form-input w-full rounded-md">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-2">
                                <div class="flex justify-between w-full">
                                    <!-- Customer Filter -->
                                    <div class="w-1/2 mr-2" wire:ignore>
                                        <label for="customer_id" class="block text-sm font-medium text-gray-700">
                                            Customer:
                                        </label>
                                        <select wire:model="customerId" id="customer_id" class="form-select w-full rounded-md">
                                            <option value="">Select Customer</option>
                                            @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ strtoupper($customer->name) }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                      <!-- Events Filter -->
                                      <div class="w-1/2 mr-2" wire:ignore>
                                        <label for="event_id" class="block text-sm font-medium text-gray-700">
                                            Event:
                                        </label>
                                        <select wire:model="eventId" id="event_id" class="form-select w-full rounded-md">
                                            <option value="">Select Event</option>
                                            @foreach ($events as $event)
                                            <option value="{{ $event->id }}">{{ strtoupper($event->name) }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-2 mb-4">
                                <!-- Deposit Type Filter -->
                                <div class="w-1/2 mr-2" wire:ignore>
                                    <label for="payment_type" class="block text-sm font-medium text-gray-700">
                                        Deposit Type:
                                    </label>
                                    <select wire:model="paymentType" id="payment_type" class="form-select w-full rounded-md">
                                        <option value="">Select Deposit Type</option>
                                        <option value="in">
                                            IN
                                        </option>
                                        <option value="out">
                                            OUT
                                        </option>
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
                                <table class="table text-sm w-full uppercase">
                                    <thead>
                                        <tr>
                                            <th class="px-6 py-3 bg-gray-50">Date</th>
                                            <th class="px-6 py-3 bg-gray-50">Customer</th>
                                            <th class="px-6 py-3 bg-gray-50">Event</th>
                                            <th class="px-6 py-3 bg-gray-50">Sales Order No.</th>
                                            <th class="px-6 py-3 bg-gray-50">Deposit Type</th>
                                            <th class="px-6 py-3 bg-gray-50">Deposit Source</th>
                                            <th class="px-6 py-3 bg-gray-50" style="text-align: right">Deposit
                                                Amount</th>
                                            <th class="px-6 py-3 bg-gray-50">Description</th>
                                            <th class="px-6 py-3 bg-gray-50">Updated By</th>
                                        </tr>
                                    </thead>
                                    <thead>
                                        <tr>
                                            <th class="px-6 py-3 bg-gray-50" colspan="8" style="text-align: right">Total Deposit :</th>
                                            <th class="px-6 py-3 bg-gray-50" style="text-align: right">Rp.
                                                {{ number_format($grandTotalAmount, 2, ',', '.') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($report as $item)
                                        <tr>
                                            <td class="px-6 py-4">{{ $item->transaction_date }}
                                            </td>
                                            <td class="px-6 py-4 uppercase">{{ $item->customer }}</td>
                                            <td class="px-6 py-4 uppercase">{{ $item->event_name }}</td>
                                            <td class="px-6 py-4">{{ $item->sales_order_number }}</td>
                                            <td class="px-6 py-4 uppercase">{{ $item->deposit_type }}</td>
                                            <td class="px-6 py-4 uppercase">{{ $item->source }}</td>
                                            <td class="px-4 py-2">
                                                Rp. {{ number_format($item->deposit_type === 'out' ? -$item->total_amount : $item->total_amount, 0, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 uppercase">{{ $item->description }}</td>
                                            <td class="px-6 py-4 uppercase">{{ $item->created_updated_by }}</td>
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
        });
        $('#event_id').select2();
        $('#event_id').on('change', function() {
            @this.set('eventId', $(this).val()); // Update the Livewire property
        });
    });
</script>
