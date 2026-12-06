<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        US Stock List Report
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
                                <button wire:click="download" class="btn btn-primary">Download US Stock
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
                                                <th class="px-4 py-2">UPC</th>
                                                <th class="px-4 py-2">Category</th>
                                                <th class="px-4 py-2">Brand</th>
                                                <th class="px-4 py-2">Description</th>
                                                <th class="px-4 py-2">Color</th>
                                                <th class="px-4 py-2">Size</th>
                                                <th class="px-4 py-2">US Stock in Hand</th>
                                                <th class="px-4 py-2">Total COGS ($)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($report as $item)
                                                <tr>
                                                    <td class="border px-4 py-2 uppercase">{{ $item->upc }}</td>
                                                    <td class="border px-4 py-2 uppercase">{{ $item->category }}</td>
                                                    <td class="border px-4 py-2 uppercase">{{ $item->brand }}</td>
                                                    <td class="border px-4 py-2 uppercase">{{ $item->name }}</td>
                                                    <td class="border px-4 py-2 uppercase">{{ $item->color }}</td>
                                                    <td class="border px-4 py-2 uppercase">{{ $item->size }}</td>
                                                    <td class="border px-4 py-2 text-right">{{ $item->stock_in_hand }}
                                                    </td>
                                                    <td class="border px-4 py-2 text-right">
                                                        ${{ number_format($item->total_cogs, 2) }}</td>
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
