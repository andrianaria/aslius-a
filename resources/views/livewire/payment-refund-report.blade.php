<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Payment & Refund Report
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
                                    Payment & Refund Report</button>
                            </div>
                            <div class="flex items-center justify-between p-2">
                                <!-- Search Filter -->
                                <div class="flex justify-between w-full">
                                    <div class="w-full mr-2">
                                        <label for="search"
                                            class="block text-sm font-medium text-gray-700">Search:</label>
                                        <input wire:model="search" type="text" id="search"
                                            class="form-input w-full rounded-md">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-2 mb-4">
                                <div class="flex justify-between w-full">
                                    <!-- Start Date Filter -->
                                    <div class="w-1/2 mr-2">
                                        <label for="start_date" class="block text-sm font-medium text-gray-700">
                                            Start Date:</label>
                                        <input wire:model="startDate" type="date" id="start_date"
                                            class="form-input w-full rounded-md">
                                    </div>

                                    <!-- End Date Filter -->
                                    <div class="w-1/2 mr-2">
                                        <label for="end_date" class="block text-sm font-medium text-gray-700">End Date:
                                        </label>
                                        <input wire:model="endDate" type="date" id="end_date"
                                            class="form-input w-full rounded-md">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-2 mb-4">
                                <div class="flex justify-between w-full">
                                    <!-- Customer Filter -->
                                    <div class="w-1/2 mr-2" wire:ignore>
                                        <label for="event_id" class="block text-sm font-medium text-gray-700">
                                            Event:
                                        </label>
                                        <select wire:model="eventId" id="event_id"
                                            class="form-select w-full rounded-md">
                                            <option value="">Select Event</option>
                                            @foreach ($events as $event)
                                                <option value="{{ $event->id }}">{{ strtoupper($event->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Payment Type Filter -->
                                    <div class="w-1/2 mr-2" wire:ignore>
                                        <label for="payment_type" class="block text-sm font-medium text-gray-700">
                                            Payment Type:
                                        </label>
                                        <select wire:model="paymentType" id="payment_type"
                                            class="form-select w-full rounded-md">
                                            <option value="">Select Payment Type</option>
                                            <option value="payment">
                                                PAYMENT
                                            </option>
                                            <option value="refund">
                                                REFUND
                                            </option>
                                        </select>
                                    </div>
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
                                                <th class="px-6 py-3 bg-gray-50">Event</th>
                                                <th class="px-6 py-3 bg-gray-50">Sales Order No.</th>
                                                <th class="px-6 py-3 bg-gray-50">Customer</th>
                                                <th class="px-6 py-3 bg-gray-50">Payment Type</th>
                                                <th class="px-6 py-3 bg-gray-50" style="text-align: right">Payment
                                                    Amount</th>
                                            </tr>
                                        </thead>
                                        <thead>
                                            <tr>
                                                <th class="px-6 py-3 bg-gray-50" colspan="5"
                                                    style="text-align: right">Grand Total :</th>
                                                <th class="px-6 py-3 bg-gray-50" style="text-align: right">Rp.
                                                    {{ number_format($grandTotalAmount, 2, ',', '.') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($report as $item)
                                                <tr>
                                                    <td class="px-6 py-4">{{ $item->transaction_date }}
                                                    </td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->event_name }}</td>
                                                    <td class="px-6 py-4">{{ $item->sales_order_number }}</td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->customer }}</td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->payment_type }}</td>
                                                    <td class="px-6 py-4" style="text-align: right"> Rp.
                                                        {{ number_format($item->total_amount, 2, ',', '.') }}</td>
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
        $('#event_id').select2();
        $('#event_id').on('change', function() {
            @this.set('eventId', $(this).val()); // Update the Livewire property
        });
    });
</script>
