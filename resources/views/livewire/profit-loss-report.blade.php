<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Profit & Loss Report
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
                                    Profit & Loss Report</button>
                            </div>

                            <!-- Filters -->
                            <div class="flex items-center justify-between p-2 mb-4">
                                <div class="flex justify-between w-full">
                                    <div class="w-1/3 mr-2">
                                        <label for="date_filter"
                                            class="block text-sm font-medium text-gray-700">Period:</label>
                                        <select wire:model="dateFilter" id="date_filter"
                                            class="form-select w-full rounded-md">
                                            <option value="today">Today</option>
                                            <option value="this_week">This Week</option>
                                            <option value="this_month">This Month</option>
                                            <option value="last_month">Last Month</option>
                                            <option value="custom_period">Custom Period</option>
                                        </select>
                                    </div>
                                    <div class="w-1/3 mr-2" wire:ignore>
                                        <label for="start_date"
                                            class="block text-sm font-medium text-gray-700 w-full">Start
                                            Date:</label>
                                        <input wire:model="startDate" type="date" id="start_date"
                                            class="form-input w-full rounded-md"
                                            {{ $dateFilter !== 'custom_period' ? '' : '' }}>
                                    </div>
                                    <div class="w-1/3" wire:ignore>
                                        <label for="end_date" class="block text-sm font-medium text-gray-700 w-full">End
                                            Date:</label>
                                        <input wire:model="endDate" type="date" id="end_date"
                                            class="form-input w-full rounded-md"
                                            {{ $dateFilter !== 'custom_period' ? '' : '' }}>
                                    </div>

                                </div>
                            </div>

                            <!-- Grand Totals Section -->
                            <div
                                class="flex items-center justify-between p-4 mb-4 bg-blue-500 text-white rounded-lg shadow-lg">
                                <h3 class="text-2xl font-bold mb-2">Summary</h3>
                                {{-- <div class="grid grid-cols-3 gap-4"> --}}
                                <div>
                                    <span class="font-semibold">Grand Total Sales:</span>
                                    <span class="block text-right">Rp.
                                        {{ number_format($grandTotalSales, 2, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="font-semibold">Grand Total COGS:</span>
                                    <span class="block text-right">Rp.
                                        {{ number_format($grandTotalCogs, 2, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="font-semibold">Grand Total Profit:</span>
                                    <span class="block text-right">Rp.
                                        {{ number_format($grandTotalProfit, 2, ',', '.') }}</span>
                                </div>
                                {{-- </div> --}}
                            </div>

                            <!-- Report Data -->
                            @if ($report->isEmpty())
                                <p class="p-4 text-center">No data available.</p>
                            @else
                                <div class="mt-4 mb-4">
                                    {{ $report->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-xs w-full uppercase">
                                        <thead>
                                            <tr>
                                                <th class="px-6 py-3 bg-gray-50">Date</th>
                                                <th class="px-6 py-3 bg-gray-50">Sales Order No.</th>
                                                <th class="px-6 py-3 bg-gray-50">Event</th>
                                                <th class="px-6 py-3 bg-gray-50">Customer</th>
                                                <th class="px-6 py-3 bg-gray-50" style="text-align: right">Total Amount
                                                </th>
                                                <th class="px-6 py-3 bg-gray-50" style="text-align: right">Total COGS
                                                </th>
                                                <th class="px-6 py-3 bg-gray-50" style="text-align: right">Profit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($report as $item)
                                                @php
                                                    $totalCogs = 0;
                                                    foreach ($item->salesOrderItems as $salesOrderItem) {
                                                        $salesOrderItemPullStock =
                                                            $salesOrderItem->salesOrderItemPullStock ?? [];
                                                        foreach ($salesOrderItemPullStock as $pullStock) {
                                                            $totalCogs +=
                                                                $pullStock->packingLabelItem->total_cogs_in_idr ?? 0;
                                                        }
                                                    }
                                                    $profit = $item->total_amount - $totalCogs;
                                                @endphp
                                                <tr>
                                                    <td class="px-6 py-4">
                                                        {{ \Carbon\Carbon::parse($item->order_date)->format('d M Y') }}
                                                    </td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->sales_order_number }}</td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->event->name }}</td>
                                                    <td class="px-6 py-4 uppercase">{{ $item->customer->name }}</td>
                                                    <td class="px-6 py-4" style="text-align: right">Rp.
                                                        {{ number_format($item->total_amount, 2, ',', '.') }}</td>
                                                    <td class="px-6 py-4" style="text-align: right">Rp.
                                                        {{ number_format($totalCogs, 2, ',', '.') }}</td>
                                                    <td class="px-6 py-4" style="text-align: right">Rp.
                                                        {{ number_format($profit, 2, ',', '.') }}</td>
                                                </tr>
                                                @if ($item->salesOrderItems)
                                                    @foreach ($item->salesOrderItems as $salesOrderItem)
                                                        @php
                                                            $totalCogs = 0;
                                                            $salesOrderItemPullStock =
                                                                $salesOrderItem->salesOrderItemPullStock ?? []; // Default to an empty array if null
                                                            foreach ($salesOrderItemPullStock as $pullStock) {
                                                                $totalCogs +=
                                                                    $pullStock->packingLabelItem->total_cogs_in_idr ??
                                                                    0;
                                                            }
                                                            $profit = $salesOrderItem->total_amount - $totalCogs;
                                                            // $profit = $salesOrderItem->total_amount - $totalCogs;
                                                        @endphp
                                                        <tr>
                                                            <td colspan="2"></td>
                                                            <td colspan="2" class="uppercase">
                                                                {{ $salesOrderItem->product->upc }} |
                                                                {{ $salesOrderItem->product->category->name }} -
                                                                {{ $salesOrderItem->product->brand->name }} -
                                                                {{ $salesOrderItem->product->name }}
                                                                ({{ $salesOrderItem->product->color }} -
                                                                {{ $salesOrderItem->product->size }})
                                                            </td>
                                                            <td class="text-right">Rp.
                                                                {{ number_format($salesOrderItem->total_amount, 2, ',', '.') }}
                                                            </td>
                                                            <td class="text-right">Rp.
                                                                {{ number_format($totalCogs, 2, ',', '.') }}
                                                            </td>
                                                            <td class="text-right">Rp.
                                                                {{ number_format($profit, 2, ',', '.') }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-4 mb-4">
                                    {{ $report->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
