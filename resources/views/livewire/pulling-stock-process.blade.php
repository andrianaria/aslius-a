<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Pulling Stock
    </h2>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
            <x-notification></x-notification>
            <x-confirmation></x-confirmation>
            @if ($errors->any())
                <div class="alert alert-danger p-2 mb-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="p-3 mb-4 mt-2">
                <input id="stockUpc" wire:model="stockUpc" type="text"
                    onClick="this.setSelectionRange(0, this.value.length)"
                    class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                    placeholder="Enter the UPC of the product..." />
            </div>
            @if ($product)
                <div class="px-3 mb-3 text-sm uppercase text-gray-700">
                    Product: {{ $product->category->name }} - {{ $product->brand->name }}
                    -
                    {{ $product->name }}
                    ({{ $product->color }} - {{ $product->size }})
                </div>
            @endif

            @if (!empty($stockUpc) && $salesOrderItems && $salesOrderItems->count() > 0)
                <div class="shadow rounded border mt-2 p-2">
                    <form wire:submit.prevent="pullStock">
                        @foreach ($salesOrderItems as $item)
                            <div class="mb-2">
                                <label class="btn btn-link p-0 m-0 align-baseline">
                                    <input wire:model="selectedItemId" type="radio" name="selected_item"
                                        value="{{ $item->id }}">
                                    {{ $item->salesOrder->event->name }} -
                                    ({{ $item->salesOrder->customer->name }}
                                    {{ substr($item->salesOrder->customer->phone, -4) }})
                                    , {{ \Carbon\Carbon::parse($item->salesOrder->order_date)->format('d M y') }}
                                    ,
                                        <span @class([
                                            'text-sm font-bold text-danger' => $item->quantity > 1, // 🔥 bold red if > 1
                                        ])>
                                            Qty Order: {{ $item->quantity }}
                                        </span>
                                    , Qty Pulled: {{ $item->stock_fulfilled }}
                                </label>
                            </div>
                        @endforeach

                        <div class="text-right mt-4">
                            <button type="button" class="btn btn-primary"
                                wire:click.prevent="$emit('confirmDelete', {{ $selectedItem->id }},
                            {text: `The order {{ $selectedItem->salesOrder->event->name }} -
                            ({{ $selectedItem->salesOrder->customer->name }}
                            {{ substr($selectedItem->salesOrder->customer->phone, -4) }})
                            , {{ \Carbon\Carbon::parse($selectedItem->salesOrder->order_date)->format('d M y') }} will be fulfilled with this stock`,
                            confirmButtonText: 'OK',}, 'pullStock')">
                                Confirm
                            </button>
                        </div>
                    </form>
                </div>
            @elseif (!$salesOrderItems || (!empty($stockUpc) && $salesOrderItems->count() == 0))
                <div class="px-3 mb-4 text-sm text-gray-600">No data available.</div>
            @endif

            <div class="border rounded-lg p-4 mb-4 bg-gray-50">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
                    <div>
                        <label for="pullingStockDate" class="block text-sm font-medium text-gray-700 mb-2">Pulling
                            Stock Date</label>
                        <input type="date" id="pullingStockDate" wire:model="pullingStockDate"
                            class="form-input rounded-md w-full" />
                    </div>
                    <div>
                        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">User</label>
                        <select id="user_id" wire:model="userId" class="form-select rounded w-full">
                            <option value="">Select User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="event_id" class="block text-sm font-medium text-gray-700 mb-2">Event</label>
                        <select id="event_id" wire:model="eventId" class="form-select rounded w-full">
                            <option value="">Select Event</option>
                            @foreach ($events as $event)
                                <option value="{{ $event->id }}">{{ $event->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select id="category_id" wire:model="categoryId" class="form-select rounded w-full">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="brand_id" class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                        <select id="brand_id" wire:model="brandId" class="form-select rounded w-full">
                            <option value="">Select Brand</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            @if ($filteredPullingStocks)
                <div class="mt-4 border rounded-lg scrollmenu">
                    <table class="table text-sm w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-2"><a wire:click="sortBy('event')" href="#">Event</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('customer_name')" href="#">Customer Name</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('phone')" href="#">Phone</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('upc')" href="#">UPC</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('category')" href="#">Category</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('brand')" href="#">Brand</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('description')" href="#">Description</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('color')" href="#">Color</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('size')" href="#">Size</a></th>
                                <th class="px-4 py-2">
                                    <a wire:click="sortBy('qty')" href="#">QTY</a>
                                    <br>
                                    {{ number_format($totalItems, 0, ',', '.') }}
                                </th>
                                <th class="px-4 py-2"><a wire:click="sortBy('order_number')" href="#">Order Number</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('order_date')" href="#">Order Date</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('pulling_stock_label')" href="#">Pulling Stock Label</a></th>
                                <th class="px-4 py-2"><a wire:click="sortBy('pulled_by')" href="#">Pulled By</a></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filteredPullingStocks as $stock)
                                <tr>
                                    <td class="border px-4 py-2 uppercase">
                                        {{ $stock->salesOrderItem->salesOrder->event->name }}
                                    </td>
                                    <td class="border px-4 py-2 uppercase">
                                        {{ $stock->salesOrderItem->salesOrder->customer->name }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ substr($stock->salesOrderItem->salesOrder->customer->phone, -4) }}</td>
                                    <td class="border px-4 py-2">{{ $stock->product->upc }}</td>
                                    <td class="border px-4 py-2 uppercase">
                                        {{ $stock->product->category->name }}</td>
                                    <td class="border px-4 py-2 uppercase">
                                        {{ $stock->product->brand->name }}</td>
                                    <td class="border px-4 py-2 uppercase">
                                        {{ $stock->product->name }}</td>
                                    <td class="border px-4 py-2 uppercase">
                                        {{ $stock->product->color }}</td>
                                    <td class="border px-4 py-2 uppercase">
                                        {{ $stock->product->size }}
                                    </td>
                                    <td class="border px-4 py-2 text-right">{{ $stock->pulling_qty }}</td>
                                    <td class="border px-4 py-2">
                                        <a href="{{ route('sales-orders.create', ['event_id' => $stock->salesOrderItem->salesOrder->event->id, 'order_id' => $stock->salesOrderItem->salesOrder->id]) }}"
                                            class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                            {{ $stock->salesOrderItem->salesOrder->sales_order_number }}</a>
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ \Carbon\Carbon::parse($stock->salesOrderItem->salesOrder->order_date)->format('d M Y') }}
                                    </td>
                                    <td class="border px-4 py-2 uppercase break-words whitespace-normal max-w-xs">
                                        {{ $stock->pulling_stock_label }}
                                    </td>
                                    <td class="border px-4 py-2">{{ $stock->user->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Set focus on the search input field when the page loads
        document.getElementById("stockUpc").focus();
    });
    document.addEventListener('livewire:load', function() {
        Livewire.on('playNotFoundSound', function() {
            window.rollRockTone('error');
        });

        Livewire.on('playSuccessSound', function() {
            window.rollRockTone('success');
        });
    });

    window.addEventListener('confirmPartialPull', event => {
        const msg =
            `Only ${event.detail.actualPulledQty} out of ${event.detail.stockToPull} can be pulled. Continue?`;
        if (confirm(msg)) {
            Livewire.emit('confirmPullStock', event.detail.actualPulledQty);
        }
    });
</script>
