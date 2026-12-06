<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $packingLabelId ? 'Edit Packing List' : 'Add New Packing List' }}
    </h2>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
            <x-notification></x-notification>

            @if ($errors->any())
                <div class="alert alert-danger p-2 mb-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form wire:submit.prevent="store" onkeydown="return event.key != 'Enter';">
                @csrf
                <div class="mb-4">
                    @if ($packingLabel->status == 'pending')
                        <span class="rounded-full px-2 py-1 bg-red-500 text-white">Pending</span>
                    @elseif($packingLabel->status == 'shipped')
                        <span class="rounded-full px-2 py-1 bg-green-500 text-white">Shipped</span>
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="packing_label_number" class="block font-medium text-gray-700 text-sm mb-2">Packing
                            Label Number</label>
                        <input wire:model="packing_label_number" type="text" name="packing_label_number"
                            id="packing_label_number"
                            class="form-input uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            required>
                    </div>

                    <div class="flex justify-end p-4 mt-4">
                        <button wire:click="download" class="btn btn-primary">Download Packing List</button>
                    </div>

                    <div>
                        <label for="shipping_tracking_number"
                            class="block text-sm font-medium text-gray-700 mb-2">Shipping
                            Tracking Number</label>
                        <input wire:model="shipping_tracking_number" type="text" name="shipping_tracking_number"
                            id="shipping_tracking_number"
                            class="form-input uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="logistics_name" class="block text-sm font-medium text-gray-700 mb-2">Logistics
                            Info</label>
                        <input wire:model="logistics_name" type="text" name="logistics_name" id="logistics_name"
                            class="form-input uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>

                    <div>
                        <label for="shipping_price" class="block font-medium text-sm text-gray-700 mb-2">Shipping
                            Price</label>
                        <input wire:model="shipping_price" type="text" name="shipping_price" id="shipping_price"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">

                    <div class="mb-4">
                        <label for="shipping_date" class="block text-sm font-medium text-gray-700">Shipping Date</label>
                        <input type="date" id="shipping_date"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            wire:model="shipping_date">
                    </div>
                    <div class="mb-4">
                        <label for="eta" class="block text-sm font-medium text-gray-700">Estimated Arrival
                            Date</label>
                        <input type="date" id="eta"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            wire:model="eta">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">

                    <div class="mb-4">
                        <label for="shipping_address" class="block text-sm font-medium text-gray-700">Shipping
                            Address</label>
                        <textarea id="shipping_address"
                            class="form-input uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            wire:model="shipping_address"></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">

                    <div class="mb-4">
                        <label for="total_weight" class="block text-sm font-medium text-gray-700">Total Weight</label>
                        <input type="number" id="total_weight"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            wire:model="total_weight">
                    </div>

                    <div class="mb-4">
                        <label for="total_box" class="block text-sm font-medium text-gray-700">Total Box</label>
                        <input type="number" id="total_box"
                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            wire:model="total_box" readonly>
                    </div>

                </div>


                <hr />

                <div class="mt-4">
                    @if ($packingLabel->status != 'shipped')
                        <!-- Search Product to Add Section -->
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 mb-2">Add
                                product</label>

                            <div class="w-full mb-2">
                                <input type="text" onClick="this.setSelectionRange(0, this.value.length)"
                                    class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                    placeholder="Search Product..." wire:model="search" />
                            </div>
                            @if (!empty($search) && count($products) > 0)
                                <div class="shadow rounded border mt-2 p-2">
                                    <ul>
                                        @foreach ($products as $product)
                                            <li class="mb-1">
                                                <button wire:click="addItem({{ $product->id }})" type="button"
                                                    class="btn btn-link p-0 m-0 align-baseline uppercase">
                                                    {{ $product->upc }} -
                                                    {{ $product->category->name }} -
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
                            <div class="mt-4">
                                <input id="addToNewBox" wire:model="addToNewBox" type="checkbox"
                                    class="form-checkbox text-blue-500">
                                <span class="ml-2 text-gray-700">Add to new box</span>
                            </div>
                            @can('isMasterAdmin', auth()->user())
                                <div>
                                    <button type="button" class="mt-4 btn btn-primary"
                                        wire:click="$emit('openModal', 'product-create-modal')">Create
                                        new product</button>
                                </div>
                            @endcan
                        </div>
                    @endif

                    <div class="mt-4 text-right">
                        <a href="{{ route('packing-labels') }}" class="btn btn-secondary mr-2">Back</a>
                        @if ($isEditing && $packingLabelId && $packingLabel->status != 'shipped')
                            <button type="button" wire:click="markAsShipped()" class="btn btn-primary mr-2">
                                Mark as Shipped
                            </button>
                        @endif
                        <button type="submit" class="btn btn-primary">
                            Save Packing List
                        </button>
                    </div>

                    <label class="mt-3 block font-medium text-sm text-gray-700 mb-2">Products</label>
                    <div class="border rounded-lg scrollmenu">

                        <table class="table w-full mb-3 uppercase">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2">UPC</th>
                                    <th class="px-4 py-2 wrap-text">Category</th>
                                    <th class="px-4 py-2 wrap-text">Brand</th>
                                    <th class="px-4 py-2 wrap-text fixed-width-300">Description</th>
                                    <th class="px-4 py-2 wrap-text">Color</th>
                                    <th class="px-4 py-2 wrap-text">Size</th>
                                    <th class="px-4 py-2">US Price Tag</th>
                                    <th class="px-4 py-2">Box</th>
                                    <th class="px-4 py-2">Quantity</th>
                                    @if ($packingLabel->status != 'shipped')
                                        <th class="px-4 py-2">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $index => $item)
                                    <tr>
                                        <td class="border px-4 py-2">
                                            {{ $item['upc'] }}
                                        </td>
                                        <td class="border px-4 py-2 wrap-text">
                                            {{ $item['category'] }}
                                        </td>
                                        <td class="border px-4 py-2 wrap-text">
                                            {{ $item['brand'] }}
                                        </td>
                                        <td class="border px-4 py-2 uppercase  wrap-text fixed-width-300">
                                            {{ $item['name'] }}
                                        </td>
                                        <td class="border px-4 py-2 wrap-text">
                                            {{ $item['color'] }}
                                        </td>
                                        <td class="border px-4 py-2 wrap-text">
                                            {{ $item['size'] }}
                                        </td>
                                        <td class="border px-4 py-2 uppercase">
                                            $ {{ number_format($item['price'], 2, ',', '.') }}
                                        </td>
                                        <td class="border px-4 py-2">
                                            @if ($packingLabel->status != 'shipped')
                                                <input type="number" wire:model="items.{{ $index }}.box"
                                                    class="form-control fixed-width-80" />
                                            @else
                                                {{ $item['box'] }}
                                            @endif
                                        </td>
                                        <td class="border px-4 py-2">
                                            @if ($packingLabel->status != 'shipped')
                                                <input type="number" wire:model="items.{{ $index }}.quantity"
                                                    class="form-control fixed-width-80" min="1" />
                                            @else
                                                {{ $item['quantity'] }}
                                            @endif
                                        </td>
                                        @if ($packingLabel->status != 'shipped')
                                            <td class="border px-4 py-2">
                                                <button
                                                    wire:click.prevent="$emit('confirmation',
                                                { title: 'Are you sure to remove this item?', text: 'Item will be removed permanently' },
                                                'removeItem',
                                                {{ $index }}
                                            )"
                                                    type="button" class="btn btn-danger"><i
                                                        class="fas fa-trash"></i></button>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>

                    <div class="mt-4 text-right">
                        <a href="{{ route('packing-labels') }}" class="btn btn-secondary mr-2">Back</a>
                        @if ($isEditing && $packingLabelId && $packingLabel->status != 'shipped')
                            <button type="button" wire:click="markAsShipped()" class="btn btn-primary mr-2">
                                Mark as Shipped
                            </button>
                        @endif
                        <button type="submit" class="btn btn-primary">
                            Save Packing List
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<x-confirmation></x-confirmation>

<script>
    document.addEventListener('rollrock:ready', function() {
        // Initialize any necessary JavaScript components (e.g., date pickers, etc.)
    });
</script>
