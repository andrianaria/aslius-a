<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $isEditing ? ($order->is_paid ? 'US Receiving(' . $order->order_number . ')' : 'Update US Receiving') : 'Create US Receiving' }}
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
                                    <button class="btn btn-primary">Process US Receiving</button>
                                </div>
                            @endif
                            <div class="mb-4">
                                <form onkeydown="return event.key != 'Enter';">
                                    <!-- Event -->
                                    <div class="mb-3">
                                        <label for="event_id" class="block font-medium text-gray-700 mb-2">Event</label>
                                        <div class="flex align-items-center" wire:ignore>
                                            <select wire:model="event_id" id="event_id"
                                                class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm border-gray-300 rounded-md"
                                                {{ $order->is_paid || $order->is_canceled ? 'disabled' : '' }}>
                                                <option value="">Select Event</option>
                                                @foreach ($events as $event)
                                                    <option value="{{ $event->id }}">
                                                        {{ strtoupper($event->name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('event_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <!-- Customer -->
                                    <div class="row mb-2">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="mb-3">
                                                <label for="warehouse_id"
                                                    class="block font-medium text-sm text-gray-700 mb-2">Warehouse</label>
                                                <div class="flex align-items-center" wire:ignore>
                                                    <select disabled wire:model="warehouse_id" id="warehouse_id"
                                                        class="form-control uppercase w-3/4 focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text-sm border-gray-300 rounded-md"
                                                        {{ $order->is_paid ? 'disabled' : '' }}>
                                                        <option value="">Choose Warehouse</option>
                                                        @foreach ($warehouses as $warehouse)
                                                            <option value="{{ $warehouse->id }}">{{ $warehouse->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    @error('warehouse_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <hr />
                                    <div>
                                        @error('product')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="mt-4">
                                        <!-- Search Product to Add Section -->
                                        @if (!$order->is_paid)
                                            <div class="mb-4">
                                                <label class="block font-medium text-sm text-gray-700 mb-2">Add
                                                    Product</label>
                                                <input id="searchInput" type="text"
                                                    onClick="this.setSelectionRange(0, this.value.length)"
                                                    class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                                    placeholder="Find product..." wire:model="search" />
                                                @if (!empty($search) && $products->count() > 0)
                                                    <div class="shadow rounded border mt-2 p-2">
                                                        <ul>
                                                            @foreach ($products as $product)
                                                                <li class="mb-1">
                                                                    <button wire:click="addItem({{ $product->id }})"
                                                                        type="button"
                                                                        class="btn btn-link p-0 m-0 align-baseline uppercase">{{ $product->upc }}
                                                                        - {{ $product->category->name }} -
                                                                        {{ $product->brand->name }}
                                                                        -
                                                                        {{ $product->name }}
                                                                        ({{ $product->color }} - {{ $product->size }})
                                                                    </button>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @elseif (!empty($search) && $products->count() == 0)
                                                    <div class="shadow rounded border mt-2 p-2"> No product found.
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        <label class="mt-3 block font-medium text-sm text-gray-700 mb-2">Product</label>
                                        <div class="flex flex-wrap gap-4 mb-6">
                                            <div class="flex-1 bg-white rounded-lg shadow-md p-6 text-center">
                                                <h3 class="text-gray-600 text-lg font-semibold">Total Quantity</h3>
                                                <p class="text-xl font-bold text-blue-600">{{ $this->totalQty }}</p>
                                            </div>
                                        </div>
                                        <div class="border rounded-lg scrollmenu">

                                            <table class="table w-full mb-3 uppercase">
                                                <thead>
                                                    <tr>
                                                        <th class="px-4 py-2">No</th>
                                                        <th class="px-4 py-2">UPC</th>
                                                        <th class="px-4 py-2">Product</th>
                                                        <th class="px-4 py-2">Qty</th>
                                                        <!--<th class="px-4 py-2">Price</th>
                                                        <th class="px-4 py-2">Total</th>-->
                                                        @if (!$order->is_paid)
                                                            <th class="px-4 py-2">Action</th>
                                                        @endif
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($items as $index => $item)
                                                        <tr>
                                                            <td class="border px-4 py-2">
                                                                {{ $loop->count - $loop->iteration + 1 }}
                                                            </td>
                                                            <td class="border px-4 py-2">
                                                                {{ $item['upc'] }}
                                                            </td>
                                                            <td class="border px-4 py-2">
                                                                {{ strtoupper($item['name']) }}
                                                            </td>
                                                            <td class="border px-4 py-2">
                                                                @if (!$order->is_paid)
                                                                    <input type="number"
                                                                        wire:model="items.{{ $index }}.quantity"
                                                                        class="form-control" min="1" />
                                                                @else
                                                                    {{ $item['quantity'] }}
                                                                @endif
                                                            </td>
                                                            <!-- <td class="border px-4 py-2">$
                                                                {{ number_format($item['purchase_price'], 2, ',', '.') }}
                                                            </td>
                                                            <td class="border px-4 py-2">
                                                                $
                                                                {{ number_format(floatval($item['purchase_price']) * intval($item['quantity']), 2, ',', '.') }}
                                                            </td>-->
                                                            @if (!$order->is_paid)
                                                                <td class="border px-4 py-2">
                                                                    <button type="button"
                                                                        wire:click="removeItem({{ $index }})"
                                                                        class="btn btn-danger"><i
                                                                            class="fas fa-trash"></i></button>
                                                                </td>
                                                            @endif
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                        </div>

                                        <!-- shipping price -->
                                        <!-- <div class="mt-4 mb-3 text-right w-full">
                                            <label for="shipping_price"
                                                class="block font-medium text-sm text-gray-700 mb-2">Shipping Fee
                                                (optional)
                                            </label>
                                            @if (!$order->is_paid)
<input type="text" wire:model="shipping_price" id="shipping_price"
                                                    class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                                    placeholder="Shipping Fee...">
@else
$
                                                {{ number_format($order->shipping_price, 2, ',', '.') }}
@endif
                                            @error('shipping_price')
    <span class="text-danger">{{ $message }}</span>
@enderror
                                        </div>-->
                                        <!-- Total Amount Section -->
                                        <!-- <div class="mt-3 mb-3 text-right">
                                            <span class="block font-semibold mb-2">Total : $
                                                {{ number_format($totalAmount, 2, ',', '.') }}</span>
                                        </div>-->
                                    </div>
                                    <hr />


                                    <!-- Submit Button -->

                                    <div class="text-right mt-4">
                                        <a href="{{ route('purchase-orders') }}" class="btn btn-secondary">Back</a>
                                        @if (!$order->is_published)
                                            <button type="button" class="btn btn-primary"
                                                wire:click="createOrder()">Save US Receiving
                                                List</button>
                                            <button type="button" class="btn btn-primary"
                                                wire:click="createOrder(true)">Save & Publish</button>
                                        @endif
                                    </div>
                                </form>
                            </div>
                            <x-notification></x-notification>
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
            @this.set('customer_id', $(this).val()); // Update the Livewire property
            @this.call('customerChanged'); // Trigger the Livewire method
        });

        $('#event_id').select2();
        $('#event_id').on('change', function() {
            @this.set('event_id', $(this).val()); // Update the Livewire property
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        // Set focus on the search input field when the page loads
        document.getElementById("searchInput").focus();
    });
    document.addEventListener('livewire:load', function() {
        Livewire.on('playNotFoundSound', function() {
            window.rollRockTone('error');
        });

        Livewire.on('playSuccessSound', function() {
            window.rollRockTone('success');
        });
    });
</script>
