<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Product List') }}
    </h2>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-6">
                            <x-notification></x-notification>
                            <div class="flex items-center justify-between p-3 mb-4">
                                <div class="flex-grow">
                                    <!-- Search input -->
                                    <input id="searchInput" wire:model="search" type="text"
                                        class="form-input w-full focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text-sm border-gray-300 rounded-md"
                                        placeholder="Search Products..." />
                                </div>

                                @can('isMasterAdmin', auth()->user())
                                    {{-- Check if user is Master Admin --}}
                                    <div class="ml-4">
                                        <!-- Add Products button -->
                                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                                            Add Product
                                        </a>
                                    </div>
                                @endcan
                                <div class="ml-4">
                                    <!-- Update UPC button -->
                                    <button type = "button" wire:click.prevent="editProduct" class="btn btn-primary">
                                        {{ $editingProductUpc ? 'Stop Editing UPC' : 'Update UPC' }}
                                    </button>
                                </div>

                            </div>
                            <div class="ml-2 space-y-2 mb-2">
                                {{-- SO Event --}}
                                <div class="grid grid-cols-[120px_1fr] items-center gap-3" wire:ignore>
                                    <label for="event_id" class="text-sm font-medium text-gray-700">
                                        SO Event
                                    </label>
                                    <select id="event_id" wire:model="eventId"
                                        class="form-select rounded w-full">
                                        <option value="">Select SO Event</option>
                                        @foreach ($events as $event)
                                            <option value="{{ $event->id }}">{{ strtoupper($event->name) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Category --}}
                                <div class="grid grid-cols-[120px_1fr] items-center gap-3" wire:ignore>
                                    <label for="category_id" class="text-sm font-medium text-gray-700">
                                        Category
                                    </label>
                                    <select id="category_id" wire:model="categoryId"
                                        class="form-select rounded w-full uppercase">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ strtoupper($category->name) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Brand --}}
                                <div class="grid grid-cols-[120px_1fr] items-center gap-3" wire:ignore>
                                    <label for="brand_id" class="text-sm font-medium text-gray-700">
                                        Brand
                                    </label>
                                    <select id="brand_id" wire:model="brandId"
                                        class="form-select rounded w-full uppercase">
                                        <option value="">Select Brand</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ strtoupper($brand->name) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div>
                                <div class="ml-2 w-full flex-grow">
                                    <label for="onlyEmptyUpc" class="inline-flex items-center">
                                        <input id="onlyEmptyUpc" wire:model="onlyEmptyUpc" type="checkbox"
                                            class="form-checkbox text-blue-500">
                                        <span class="ml-2 text-gray-700">Show only Products with no UPC</span>
                                    </label>
                                </div>
                                <div class="ml-2 w-full flex-grow">
                                    <label for="onlyHaveUpc" class="inline-flex items-center">
                                        <input id="onlyHaveUpc" wire:model="onlyHaveUpc" type="checkbox"
                                            class="form-checkbox text-blue-500">
                                        <span class="ml-2 text-gray-700">Show only Products with UPC</span>
                                    </label>
                                </div>
                                <div class="ml-2 w-full flex-grow">
                                    <label for="showInactive" class="inline-flex items-center">
                                        <input id="showInactive" wire:model="showInactive" type="checkbox"
                                            class="form-checkbox text-blue-500">
                                        <span class="ml-2 text-gray-700">Show Inactive Products</span>
                                    </label>
                                </div>
                                {{-- <div class="ml-2 w-full flex-grow">
                                    <label for="onlyEmptyPriceTag" class="inline-flex items-center">
                                        <input id="onlyEmptyPriceTag" wire:model="onlyEmptyPriceTag" type="checkbox"
                                            class="form-checkbox text-blue-500">
                                        <span class="ml-2 text-gray-700">Show only Products with 0 Price Tag</span>
                                    </label>
                                </div> --}}
                            </div>
                            <div id="product-list-shortcut-hint" class="ml-2 mb-4 text-xs text-gray-500">
                                Tip: press <span class="font-semibold">Left Arrow</span> for previous page and
                                <span class="font-semibold">Right Arrow</span> for next page.
                            </div>
                            @if ($products->isEmpty() && $search == '')
                                @can('isMasterAdmin', auth()->user())
                                    {{-- Check if user is Master Admin --}}
                                    <p class="p-4 text-center">No data available.
                                        <a href="{{ route('products.create') }}"
                                            class="text-blue-600 hover:text-blue-800">Create a new product</a>
                                    </p>
                                @endcan
                            @else
                                <div id="product-list-pagination-top" class="mt-4 mb-4">
                                    {{ $products->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-xxs uppercase">
                                        <thead>
                                            <tr>
                                                <th class="sticky-col sticky-left" style="z-index: 1; left: 0;"></th>
                                                <!-- <th class="w-1/9"><a wire:click="sortBy('internal_barcode')"
                                                        href="#">Code</a></th> -->
                                                <th class="w-1/10 text-xxs sticky-col sticky-left hide-on-mobile"
                                                    style="z-index: 1; left: 20px;">UPC</th>
                                                <th class="w-1/10 text-xxs sticky-col sticky-left"
                                                    style="z-index: 1; left: 20px;">Picture</th>
                                                <th class="w-1/10 text-xxs hide-on-mobile">Category</a></th>
                                                <th class="w-1/10 text-xxs"><a
                                                        wire:click="sortBy('brand')"href="#">Brand</a></th>
                                                <th class="w-1/10 text-xxs">Description</a></th>
                                                <th class="w-1/10 text-xxs">Color</a></th>
                                                <th class="w-1/10 text-xxs">Size</th>
                                                <th class="wrap-text text-xxs"><a wire:click="sortBy('order_delta')"
                                                        href="#">Order Delta (New)</a>
                                                    <br>
                                                    {{ number_format($grand_total_order_delta) }}
                                                </th>
                                                <th class="wrap-text text-xxs"><a wire:click="sortBy('total_order')"
                                                        href="#">Total Order</a>
                                                    <br>
                                                    {{ number_format($grand_total_quantity) }}
                                                </th>
                                                <!-- <th class="wrap-text text-xxs"><a wire:click="sortBy('total_stock')"
                                                        href="#">US Rec (Old)</a></th> -->
                                                <th class="wrap-text text-xxs"><a wire:click="sortBy('total_stock')"
                                                        href="#">US Rec (New)</a>
                                                    <br>
                                                    {{ number_format($grand_total_received) }}
                                                </th>
                                                <!-- <th class="wrap-text text-xxs"><a
                                                        wire:click="sortBy('order_delta_old')" href="#">Order
                                                        Delta (Old)</a></th> -->

                                                <th class="w-1/10 text-xxs">Price</th>
                                                <th class="wrap-text text-xxs hide-on-mobile">US Price Tag</th>
                                                <th class="w-1/10 text-xxs hide-on-mobile">Notes</th>
                                                @can('isMasterAdmin', auth()->user())
                                                    <th class="w-1/10 text-xxs hide-on-mobile">Actions</th>
                                                @endcan
                                                <th class="w-1/10 text-xxs hide-on-mobile">Active?</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-xxs">
                                            @foreach ($products as $product)
                                                <tr>
                                                    <td class="text-xxs sticky-col sticky-left"
                                                        style="z-index: 1; left: 0;">
                                                        <button wire:click="toggleAccordion({{ $product->id }})">
                                                            @if (!empty($accordionOpen[$product->id]))
                                                                <i class="fas fa-chevron-down"></i>
                                                                <!-- Accordion is open -->
                                                            @else
                                                                <i class="fas fa-chevron-right"></i>
                                                                <!-- Accordion is closed -->
                                                            @endif
                                                        </button>
                                                    </td>
                                                    <!-- <td class="whitespace-no-wrap">{{ $product->internal_barcode }}
                                                    </td> -->
                                                    <td class="whitespace-no-wrap text-xxs sticky-col sticky-left hide-on-mobile"
                                                        style="z-index: 1; left: 20px;">
                                                        @if ($editingProductUpc)
                                                            <input id="upc_{{ $product->id }}" type="text"
                                                                class="form-control uppercase"
                                                                wire:model.lazy="upcs.{{ $product->id }}"
                                                                wire:keydown.enter.prevent="focusNext($event.target, {{ $product->id }})"
                                                                wire:keydown.tab.prevent="focusNext($event.target, {{ $product->id }})"
                                                                wire:change="updateUpc({{ $product->id }})">
                                                        @else
                                                            {{ $product->upc }}
                                                        @endif
                                                    </td>
                                                    <td class="whitespace-no-wrap text-xxs sticky-col sticky-left"
                                                        style="z-index: 1; left: 20px;">
                                                        @if ($product->picture_url && file_exists(public_path($product->picture_url)))
                                                            <img src="{{ $product->picture_url }}"
                                                                alt="Product Picture" height="100px" height="auto">
                                                        @else
                                                            <img src="/assets/default-thumbnail.svg"
                                                                alt="Default Thumbnail" width="60px"
                                                                height="auto">
                                                        @endif
                                                    </td>
                                                    <td class="wrap-text uppercase text-xxs hide-on-mobile">
                                                        {{ $product->category_name }} </td>
                                                    <td class="wrap-text uppercase text-xxs">
                                                        {{ $product->brand_name }} </td>
                                                    <td class="wrap-text uppercase text-xxs">
                                                        {{ $product->name }} </td>
                                                    <td class="wrap-text uppercase text-xxs w-auto sm:w-24 break-words whitespace-normal">{{ $product->color }}
                                                    </td>
                                                    <td class="wrap-text text-center uppercase text-xxs">
                                                        {{ $product->size }}
                                                    </td>
                                                    <td
                                                        class="whitespace-no-wrap text-right text-xxs {{ $product->order_delta < 0 ? 'text-red-600' : '' }} ">
                                                        {{ number_format($product->order_delta ?? 0) }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right text-xxs">
                                                        {{ number_format($product->total_quantity ?? 0) }}
                                                    </td>
                                                    <!-- <td class="whitespace-no-wrap text-right text-xxs">
                                                        {{ number_format($product->total_stock ?? 0) }}
                                                    </td> -->
                                                    <td class="whitespace-no-wrap text-right text-xxs">
                                                        {{ number_format($product->total_received ?? 0) }}
                                                    </td>
                                                    <!-- <td class="whitespace-no-wrap text-right text-xxs {{ $product->order_delta_old < 0 ? 'text-red-600' : '' }} ">
                                                        {{ number_format($product->order_delta_old ?? 0) }}
                                                    </td> -->

                                                    <td class="whitespace-no-wrap text-right text-xxs">
                                                        @if ($editingPriceId === $product->id)
                                                            <input type="text" class="form-control"
                                                                wire:model.defer="editedPrice" id="price"
                                                                wire:blur="updatePrice({{ $product->id }})">
                                                        @else
                                                        Rp.
                                                        {{ number_format($product->price_ig, 2, ',', '.') }}
                                                            <button type = "button"
                                                                wire:click.prevent="editPrice({{ $product->id }})"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right text-xxs hide-on-mobile">
                                                        @if ($editingPriceTagId === $product->id)
                                                            <input type="text" class="form-control"
                                                                wire:model.defer="editedPriceTag" id="priceTag"
                                                                wire:blur="updatePriceTag({{ $product->id }})">
                                                        @else
                                                            $
                                                            {{ number_format($product->purchase_price, 2, ',', '.') }}
                                                            <button type = "button"
                                                                wire:click.prevent="editPriceTag({{ $product->id }})"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                    <td class="wrap-text text-xxs hide-on-mobile">
                                                        @if ($editingNotesId === $product->id)
                                                            <input type="text" class="form-control uppercase"
                                                                wire:model.defer="editedNotes" id="notes"
                                                                wire:blur="updateNotes({{ $product->id }})">
                                                        @else
                                                            {{ $product->remarks }}
                                                            <button type = "button"
                                                                wire:click.prevent="editNotes({{ $product->id }})"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                    @can('isMasterAdmin', auth()->user())
                                                        <td class="text-center text-xxs hide-on-mobile">
                                                            {{-- Check if user is Master Admin --}}
                                                            <a href="{{ route('products.create', ['productId' => $product->id]) }}"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                <i class="fas fa-edit"></i> <!-- Font Awesome edit icon -->
                                                            </a>
                                                            <a href="#"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer"
                                                                wire:click.prevent="$emit('confirmDeleteProduct', {{ $product->id }})">
                                                                <i class="fas fa-trash"></i>
                                                                <!-- Font Awesome edit icon -->
                                                            </a>
                                                        </td>
                                                    @endcan
                                                    <td class="whitespace-no-wrap text-right text-xxs hide-on-mobile">
                                                        <div
                                                            class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                                                            <input {{ $product->is_active ? 'checked' : '' }}
                                                                type="checkbox" name="toggle" id="toggle"
                                                                class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"
                                                                wire:click.prevent="$emit('confirmToggleProduct', {{ $product->id }})" />
                                                            <label for="toggle"
                                                                class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @if (!empty($accordionOpen[$product->id]) && $product->salesOrderItems->count() > 0)
                                                    <tr>
                                                        <td colspan="100%">
                                                            <div>
                                                                <table class="w-1/2 uppercase">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="text-xxs">
                                                                                <a
                                                                                    wire:click="changeSorting({{ $product->id }}, 'created_at')">
                                                                                    Date</a>
                                                                            </th>
                                                                            <th class="text-xxs"> <a
                                                                                    wire:click="changeSorting({{ $product->id }}, 'event_name')">
                                                                                    Event Name </a></th>
                                                                            <th class="text-xxs">
                                                                                <a
                                                                                    wire:click="changeSorting({{ $product->id }}, 'sales_order_number')">
                                                                                    Sales Order</a>
                                                                            </th>
                                                                            <th class="text-xxs">
                                                                                <a
                                                                                    wire:click="changeSorting({{ $product->id }}, 'created_at')">
                                                                                    Customer </a>
                                                                            </th>
                                                                            <th class="text-xxs">
                                                                                <a>
                                                                                    Phone Number </a>
                                                                            </th>
                                                                            <th class="text-xxs">
                                                                                <a
                                                                                    wire:click="changeSorting({{ $product->id }}, 'quantity')">
                                                                                    Quantity</a>
                                                                            </th>
                                                                            <th class="text-xxs">
                                                                                <a
                                                                                    wire:click="changeSorting({{ $product->id }}, 'created_by')">
                                                                                    Admin Name</a>
                                                                            </th>
                                                                            <th class="text-xxs">
                                                                                <a
                                                                                    wire:click="changeSorting({{ $product->id }}, 'is_dp_confirmed')">
                                                                                    DP Confirmed</a>
                                                                            </th>
                                                                            <th class="text-xxs">
                                                                                <a
                                                                                    wire:click="changeSorting({{ $product->id }}, 'remaining_bill')">
                                                                                    Remaining Bill</a>
                                                                            </th>
                                                                            <th class="text-xxs">
                                                                                <a>Status</a>
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="text-xxs">
                                                                        @foreach ($product->salesOrderItems as $item)
                                                                            @if ($item->salesOrder && !$item->salesOrder->is_canceled)
                                                                                <tr>
                                                                                    <td class="text-xxs">
                                                                                        {{ \Carbon\Carbon::parse($item->salesOrder->order_date)->format('d M y') ?? 'N/A' }}
                                                                                    <td class="text-xxs">
                                                                                        {{ $item->salesOrder->event->name ?? 'N/A' }}
                                                                                    </td>
                                                                                    <td class="text-xxs">
                                                                                        <a href="{{ route('sales-orders.create', ['order_id' => $item->salesOrder->id, 'event_id' => $item->salesOrder->event->id]) }}"
                                                                                            class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                                            {{ $item->salesOrder->sales_order_number }}
                                                                                        </a>
                                                                                    </td>
                                                                                    <td class="text-xxs">
                                                                                        {{ $item->salesOrder->customer->name ?? 'N/A' }}
                                                                                    <td class="text-xxs text-center">
                                                                                        {{ substr($item->salesOrder->phone_number, -4) ?? 'N/A' }}
                                                                                    <td class="text-xxs text-right">
                                                                                        {{ $item->quantity }}</td>
                                                                                    <td class="text-xxs">
                                                                                        {{ $item->salesOrder->createdByUser->name ?? 'N/A' }}
                                                                                    <td class="text-xxs">
                                                                                        {{ $item->salesOrder->isDpConfirmed() ? 'Yes' : 'N/A' }}
                                                                                    </td>
                                                                                    <td class="text-xxs">Rp.
                                                                                        {{ number_format($item->salesOrder->remainingBill(), 2, ',', '.') }}
                                                                                    </td>
                                                                                    <td class="text-xxs">
                                                                                        @if ($item->is_fulfilled)
                                                                                            <span
                                                                                                class="rounded-full px-2 py-1 bg-green-500 text-white">Fulfilled</span>
                                                                                        @endif
                                                                                        @if ($item->salesOrder->is_canceled)
                                                                                            <span
                                                                                                class="rounded-full px-2 py-1 bg-gray-800 text-white">Cancelled</span>
                                                                                            @if ($item->salesOrder->isRefunded)
                                                                                                <span
                                                                                                    class="rounded-full px-2 py-1 bg-blue-500 text-white">Refunded</span>
                                                                                            @endif
                                                                                        @else
                                                                                            @if ($item->salesOrder->is_paid)
                                                                                                <span
                                                                                                    class="rounded-full px-2 py-1 bg-green-500 text-white">Paid</span>
                                                                                            @else
                                                                                                @if ($item->salesOrder->totalPayments() > 0)
                                                                                                    <span
                                                                                                        class="rounded-full px-2 py-1 bg-yellow-500 text-white">Partially
                                                                                                        Paid</span>
                                                                                                    @if ($item->salesOrder->downPaymentConfirmed)
                                                                                                        <span
                                                                                                            class="rounded-full px-2 py-1 bg-green-500 text-white">DP
                                                                                                            Confirmed</span>
                                                                                                    @endif
                                                                                                @else
                                                                                                    <span
                                                                                                        class="rounded-full px-2 py-1 bg-red-500 text-white">Unpaid</span>
                                                                                                @endif
                                                                                            @endif
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table> {{ $products->links() }} <!-- Display pagination links -->
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<x-confirmation></x-confirmation>

<script>
    let productListPagingInProgress = false;

    function scrollProductListToTop() {
        const target = document.getElementById('product-list-pagination-top')
            || document.getElementById('product-list-shortcut-hint')
            || document.getElementById('searchInput');

        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Set focus on the search input field when the page loads
        document.getElementById("searchInput").focus();
        Livewire.on('focusNext', (nextElementId) => {
            const nextElement = document.getElementById(nextElementId);
            nextElement.focus();
            nextElement.select();
        });
        Livewire.on('focusFirstUpc', () => {
            @if ($products->isNotEmpty())
                const firstUpcInput = document.getElementById('upc_{{ $products->first()->id }}');
                firstUpcInput.focus();
                firstUpcInput.select(); // Automatically select all text inside the input
            @endif
        });

        Livewire.on('confirmToggleProduct', (id) => {
            if (confirm("Are you sure want to set active/inactive?")) {
                @this.emit('toggleProduct', id);
            }
        });

        Livewire.on('confirmDeleteProduct', (id) => {
            if (confirm("Are you sure want to delete?")) {
                @this.emit('deleteProduct', id);
            }
        });
    });
    document.addEventListener('livewire:load', function() {
        Livewire.hook('message.processed', (message, component) => {
            if (document.getElementById('notes')) {
                document.getElementById('notes').focus();
            }

            if (productListPagingInProgress) {
                productListPagingInProgress = false;
                scrollProductListToTop();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (productListPagingInProgress || e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) {
                return;
            }

            // jangan ganggu saat lagi ngetik
            const el = document.activeElement;
            const isSearchInput = el && el.id === 'searchInput';
            const tag = el.tagName.toLowerCase();
            if (!isSearchInput && (tag === 'input' || tag === 'textarea' || el.isContentEditable)) return;
            if (tag === 'select') return;
            if (document.querySelector('.select2-container--open')) return;

            if (e.key === 'ArrowRight') {
                e.preventDefault();
                productListPagingInProgress = true;
                @this.call('nextPage');
            }

            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                productListPagingInProgress = true;
                @this.call('previousPage');
            }
        });
    });
    document.addEventListener('rollrock:ready', function() {
        $('#event_id').select2().on('change', function() {
            @this.set('eventId', $(this).val());
        });
        $('#receiving_event_id').select2().on('change', function() {
            @this.set('receivingEventId', $(this).val());
        });
        $('#brand_id').select2().on('change', function() {
            @this.set('brandId', $(this).val());
        });
        $('#category_id').select2().on('change', function() {
            @this.set('categoryId', $(this).val());
        });
    });
</script>
