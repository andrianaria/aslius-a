<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Stock List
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

                            <div class="flex justify-end px-3 mb-4 mt-8">
                                <button wire:click="download" class="btn btn-primary">Export to Excel</button>
                            </div>
                            <div class="flex items-center justify-between p-3 mb-4">
                                <div class="flex-grow">
                                    <!-- Search input -->
                                    <input id="searchInput" wire:model="search" type="text"
                                        class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                        placeholder="Search Stock..." />
                                </div>
                            </div>
                            <div class="ml-2 space-y-2 mb-4">
                                <div class="grid grid-cols-[120px_1fr] items-center gap-3">
                                    <label for="category_id" class="text-sm text-gray-600">
                                        Category
                                    </label>
                                    <select id="category_id" wire:model="categoryId"
                                        class="form-select rounded w-full text-sm text-gray-600 border-gray-300 focus:border-blue-400 focus:ring-blue-400">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="grid grid-cols-[120px_1fr] items-center gap-3">
                                    <label for="brand_id" class="text-sm text-gray-600">
                                        Brand
                                    </label>
                                    <select id="brand_id" wire:model="brandId"
                                        class="form-select rounded w-full text-sm text-gray-600 border-gray-300 focus:border-blue-400 focus:ring-blue-400">
                                        <option value="">Select Brand</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="w-full flex-grow">
                                    <label for="hideZeroStock" class="inline-flex items-center">
                                        <input id="hideZeroStock" wire:model="hideZeroStock" type="checkbox"
                                            class="form-checkbox text-blue-500">
                                        <span class="ml-2 text-gray-700">Hide zero stock</span>
                                    </label>
                                </div>
                            </div>

                            @if (!$stocks && $search == '')
                                <p class="p-4 text-center">No data available.</p>
                            @else
                                <div class="mt-4 mb-4">
                                    {{ $stocks->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-sm w-full">
                                        <thead>
                                            <tr>
                                                {{-- <th class="w-1/10">Warehouse</th> --}}
                                                <th class="w-1/10">
                                                    <a wire:click="sortBy('upc')" href="#">
                                                        UPC
                                                        @if ($sortBy === 'upc')
                                                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th class="w-1/10">
                                                    <a wire:click="sortBy('category_name')" href="#">
                                                        Category
                                                        @if ($sortBy === 'category_name')
                                                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th class="w-1/10">
                                                    <a wire:click="sortBy('brand_name')" href="#">
                                                        Brand
                                                        @if ($sortBy === 'brand_name')
                                                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th class="w-1/10">
                                                    <a wire:click="sortBy('name')" href="#">
                                                        Description
                                                        @if ($sortBy === 'name')
                                                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th class="w-1/10">
                                                    <a wire:click="sortBy('color')" href="#">
                                                        Color
                                                        @if ($sortBy === 'color')
                                                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th class="w-1/10">
                                                    <a wire:click="sortBy('size')" href="#">
                                                        Size
                                                        @if ($sortBy === 'size')
                                                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th class="w-1/10">
                                                    <a wire:click="sortBy('us_stock')" href="#">
                                                        US Stock
                                                        @if ($sortBy === 'us_stock')
                                                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                                        @endif
                                                    </a>
                                                    <br>
                                                    {{ number_format($totalUsStock) }}
                                                </th>
                                                <th class="w-1/10">
                                                    <a wire:click="sortBy('jkt_stock')" href="#">
                                                        JKT Stock
                                                        @if ($sortBy === 'jkt_stock')
                                                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                                        @endif
                                                    </a>
                                                    <br>
                                                    {{ number_format($totalJktStock) }}
                                                </th>
                                                <th class="w-1/10">
                                                    <a wire:click="sortBy('stock_in_transit')" href="#">
                                                        Stock in transit
                                                        @if ($sortBy === 'stock_in_transit')
                                                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th class="w-1/10">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($stocks as $stock)
                                                <tr>
                                                    {{-- <td class="whitespace-no-wrap">
                                                        {{ $stock->warehouse_id }}</td> --}}
                                                    <td class="whitespace-no-wrap">
                                                        {{ $stock->upc }}
                                                    </td>
                                                    <td class="whitespace-no-wrap uppercase">
                                                        {{ $stock->category_name }} </td>
                                                    <td class="whitespace-no-wrap uppercase">
                                                        {{ $stock->brand_name }}</td>
                                                    <td class="whitespace-no-wrap uppercase">
                                                        {{ $stock->name }}
                                                    </td>
                                                    <td class="whitespace-no-wrap uppercase">
                                                        {{ $stock->color }}</td>
                                                    <td class="whitespace-no-wrap uppercase">
                                                        {{ $stock->size }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right">
                                                        {{ $stock->us_stock }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right">
                                                        {{ $stock->jkt_stock }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right">
                                                        {{ $stock->stock_in_transit }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-center">
                                                        <button type="button"
                                                            title="Set Lost/Damaged/Expired/Entry Mistake Stock"
                                                            wire:click="$emit('openModal', 'update-stock-status', {{ json_encode(['productId' => $stock->product_id, 'usStock' => $stock->us_stock, 'jktStock' => $stock->jkt_stock]) }})"
                                                            class="btn text-blue-600 hover:text-blue-800 cursor-pointer"><i
                                                                class="fa fa-edit"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    {{ $stocks->links() }} <!-- Display pagination links -->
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
    document.addEventListener('livewire:load', function() {
        Livewire.on('stockStatusUpdated', function() {
            toastr.success('Stock status successfully updated.');
            Livewire.emit('refreshStocks'); // Trigger a Livewire event to refresh the data
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        // Set focus on the search input field when the page loads
        document.getElementById("searchInput").focus();
    });
</script>
