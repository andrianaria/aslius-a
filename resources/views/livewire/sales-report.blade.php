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

                                    <!-- Sub Menu Filter -->
                                    <div class="w-full" wire:ignore>
                                        <label for="brand_id" class="block text-sm font-medium text-gray-700">
                                            Report Type:
                                        </label>
                                        <select wire:model.defer="reportType" id="reportType" wire:ignore
                                            class="form-select w-full rounded-md">
                                            <option value="">Select Report Type</option>
                                            <option value="1">
                                                Report by Event & Product
                                            </option>
                                            <option value="2">
                                                Report by Brand & Product
                                            </option>
                                            <option value="3">
                                                Report by Category & Brand
                                            </option>
                                            <option value="4">
                                                Report by City
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end pr-4">
                                <button wire:click="applyFilter" class="btn btn-primary">Apply Filter
                                </button>
                            </div>
                            <div wire:loading class="text-center">
                                Loading...
                            </div>
                            <div wire:loading.remove>
                                <!-- Report Data -->
                                @if (!$report && $search == '')
                                    <p class="p-4 text-center">No data.</p>
                                @else
                                    {{-- <div class="mt-4 mb-4">
                                        {{ $report->links() }}
                                    </div> --}}
                                    {{-- @if ($reportType === 1) --}}
                                    <div class="flex flex-wrap gap-4 mb-6">
                                        <div class="flex-1 bg-white rounded-lg shadow-md p-6 text-center">
                                            <h3 class="text-gray-600 text-lg font-semibold">Total Quantity</h3>
                                            <p class="text-xl font-bold text-blue-600">{{ $grandTotalQty }}</p>
                                        </div>
                                        <div class="flex-1 bg-white rounded-lg shadow-md p-6 text-center">
                                            <h3 class="text-gray-600 text-lg font-semibold">Total Gross Sales</h3>
                                            <p class="text-xl font-bold text-green-600">Rp.
                                                {{ number_format($grandTotalAmount, 2, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    {{-- @endif --}}

                                    <div class="border rounded-lg scrollmenu">
                                        @if ($reportType === '1' && $report)
                                            @foreach ($report as $event)
                                                <table class="table w-full text-lg mt-4">
                                                    <tbody>
                                                        <tr>
                                                            <td
                                                                class="px-6 py-4 uppercase !text-xl !font-bold wrap-text">
                                                                <span class="text-xl">{{ $event['name'] }} </span>
                                                                <span class="text-xl ml-4">Qty:
                                                                    {{ $event['total_qty'] }}</span>
                                                                <span class="text-xl ml-4"> |</span>
                                                                <span class="text-xl ml-4">Total: Rp.
                                                                    {{ number_format($event['total_gross'], 0, ',', '.') }}</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <table class="w-full">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">UPC
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">
                                                                            Category</th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">Brand
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">
                                                                            Description
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">Color
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">Size
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">Qty
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-right">
                                                                            Total Sales
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($event['products'] as $item)
                                                                        <tr>
                                                                            <td class="px-6 py-4 uppercase">
                                                                                {{ $item->upc }}</td>
                                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                                {{ $item->category }}
                                                                            </td>
                                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                                {{ $item->brand }}
                                                                            </td>
                                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                                {{ $item->name }}
                                                                            </td>
                                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                                {{ $item->color }}
                                                                            </td>
                                                                            <td class="px-6 py-4 uppercase">
                                                                                {{ $item->size }}</td>
                                                                            <td class="px-6 py-4">
                                                                                {{ $item->total_qty }}</td>
                                                                            <td class="px-6 py-4 text-right">Rp.
                                                                                {{ number_format($item->total_gross, 2, ',', '.') }}
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            @endforeach
                                        @endif
                                        @if ($reportType === '2' && $report)
                                            @foreach ($report as $brand)
                                                <table class="table w-full text-lg mt-4">
                                                    <tbody>
                                                        <tr>
                                                            <td
                                                                class="px-6 py-4 uppercase !text-xl !font-bold wrap-text">
                                                                <span class="text-xl">{{ $brand['name'] }} </span>
                                                                <span class="text-xl ml-4">Qty:
                                                                    {{ $brand['total_qty'] }}</span>
                                                                <span class="text-xl ml-4"> |</span>
                                                                <span class="text-xl ml-4">Total: Rp.
                                                                    {{ number_format($brand['total_gross'], 0, ',', '.') }}</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <table class="w-full">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">UPC
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">
                                                                            Category</th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">Brand
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">
                                                                            Description
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">Color
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">Size
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">Qty
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-right">
                                                                            Total Sales
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($brand['products'] as $item)
                                                                        <tr>
                                                                            <td class="px-6 py-4 uppercase">
                                                                                {{ $item->upc }}</td>
                                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                                {{ $item->category }}
                                                                            </td>
                                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                                {{ $item->brand }}
                                                                            </td>
                                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                                {{ $item->name }}
                                                                            </td>
                                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                                {{ $item->color }}
                                                                            </td>
                                                                            <td class="px-6 py-4 uppercase">
                                                                                {{ $item->size }}</td>
                                                                            <td class="px-6 py-4">
                                                                                {{ $item->total_qty }}</td>
                                                                            <td class="px-6 py-4 text-right">Rp.
                                                                                {{ number_format($item->total_gross, 2, ',', '.') }}
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            @endforeach
                                        @endif
                                        @if ($reportType === '3' && $report)
                                            @foreach ($report as $brand)
                                                <table class="table w-full text-lg mt-4">
                                                    <tbody>
                                                        <tr>
                                                            <td
                                                                class="px-6 py-4 uppercase !text-xl !font-bold wrap-text">
                                                                <span class="text-xl">{{ $brand['name'] }} </span>
                                                                <span class="text-xl ml-4">Qty:
                                                                    {{ $brand['total_qty'] }}</span>
                                                                <span class="text-xl ml-4"> |</span>
                                                                <span class="text-xl ml-4">Total: Rp.
                                                                    {{ number_format($brand['total_gross'], 0, ',', '.') }}</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <table class="w-full">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">
                                                                            Brand</th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-left">Qty
                                                                        </th>
                                                                        <th class="px-6 py-3 bg-gray-50 text-right">
                                                                            Total Sales
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($brand['products'] as $item)
                                                                        <tr>
                                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                                {{ $item->brand }}
                                                                            </td>
                                                                            <td class="px-6 py-4">
                                                                                {{ $item->total_qty }}</td>
                                                                            <td class="px-6 py-4 text-right">Rp.
                                                                                {{ number_format($item->total_gross, 2, ',', '.') }}
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            @endforeach
                                        @endif
                                        @if ($reportType === '4' && $report)
                                            <table class="w-full">
                                                <thead>
                                                    <tr>
                                                        <th class="px-6 py-3 bg-gray-50 text-left">City</th>
                                                        <th class="px-6 py-3 bg-gray-50 text-left">Qty</th>
                                                        <th class="px-6 py-3 bg-gray-50 text-right">Total Sales
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($report as $item)
                                                        <tr>
                                                            <td class="px-6 py-4 uppercase wrap-text">
                                                                {{ $item->city }}
                                                            </td>
                                                            <td class="px-6 py-4">
                                                                {{ $item->total_qty }}</td>
                                                            <td class="px-6 py-4 text-right">Rp.
                                                                {{ number_format($item->total_gross, 2, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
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

    });
</script>
