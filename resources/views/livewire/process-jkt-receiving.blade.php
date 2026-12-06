<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Process JKT Receiving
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

            <div class="grid gap-4 text-lg font-bold">
                <div>
                    <label for="packing_label_number" class="block mb-2">Packing
                        Label Number: {{ $packing_label_number }}</label>
                </div>
                <div>
                    <label for="total_box" class="block mb-2">Total of Box(es): {{ $totalBox }}</label>
                </div>
            </div>
            <div class="mt-4">
                <label for="remarks" class="block text-sm font-medium text-gray-700 mb-2">Note</label>
                <textarea id="remarks" wire:model.defer="remarks" rows="3"
                    class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                    placeholder="Add note for this JKT receiving..."></textarea>
                <div class="mt-3 text-right">
                    <button type="button" wire:click="saveRemarks" class="btn btn-primary">Save Note</button>
                </div>
            </div>

            @if (!$packingLabel->is_received)
                <div class="flex items-center justify-between p-3 mb-4 mt-2">
                    <div class="flex-grow">
                        <!-- Search input -->
                        <input id="stockUpc" wire:model="stockUpc" type="text"
                            onClick="this.setSelectionRange(0, this.value.length)"
                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                        placeholder="Enter the UPC of the received product..." />
                    </div>
                </div>
                @if (!empty($stockUpc) && $products->count() > 0)
                    <div class="shadow rounded border p-2">
                        <ul>
                            @foreach ($products as $product)
                                <li class="mb-1">
                                    <button wire:click="addStock({{ $product->id }})" type="button"
                                        class="btn btn-link p-0 m-0 align-baseline uppercase">{{ $product->upc }}
                                        - {{ $product->category->name }} - {{ $product->brand->name }}
                                        -
                                        {{ $product->name }}
                                        ({{ $product->color }} - {{ $product->size }})
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @elseif (!empty($stockUpc) && $products->count() == 0)
                    <div class="shadow rounded border mt-2 p-2"> No product found.
                    </div>
                @endif
            @endif

            <form wire:submit.prevent="store">
                @csrf

                <hr />

                <div class="mt-4">
                    <label class="mt-3 block font-medium text-sm text-gray-700 mb-2">Products</label>
                    <div class="mb-3">
                        <input id="itemSearch" wire:model.debounce.300ms="itemSearch" type="text"
                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            placeholder="Search received items by UPC, name, brand, category, color, or size..." />
                    </div>
                    <div class="border rounded-lg scrollmenu">
                        <table class="table w-full mb-3 uppercase text-xxs">
                            <thead>
                                <tr>
                                    <th class="text-xxs">UPC</th>
                                    <th class="text-xxs wrap-text">Category</th>
                                    <th class="text-xxs wrap-text">Brand</th>
                                    <th class="text-xxs wrap-text">Description</th>
                                    <th class="text-xxs wrap-text">Color</th>
                                    <th class="text-xxs wrap-text">Size</th>
                                    <th class="text-xxs">Box</th>
                                    <th class="text-xxs">Quantity</th>
                                    <th class="text-xxs wrap-text">Stock Received</th>
                                    @if (!$packingLabel->is_received)
                                        <th class="text-xxs">Actions</th>
                                    @endif
                                </tr>
                                <tr>
                                    <th colspan="7" class="text-xxs" style="text-align: right">Total :</th>
                                    <th class="text-xxs" style="text-align: right">
                                        {{ number_format($totalQty, 0, ',', '.') }}</th>
                                    <th class="text-xxs" style="text-align: right">
                                        {{ number_format($totalReceived, 0, ',', '.') }}</th>
                                    @if (!$packingLabel->is_received)
                                        <th class="text-xxs"></th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($this->visibleItems as $index => $item)
                                    <tr wire:key="receiving-item-{{ $item['id'] }}">
                                        <td class="wrap-text">
                                            {{ $item['upc'] }}
                                        </td>
                                        <td class="text-xxs uppercase wrap-text">
                                            {{ $item['category'] }}
                                        </td>
                                        <td class="text-xxs uppercase wrap-text">
                                            {{ $item['brand'] }}</td>
                                        <td class="text-xxs uppercase wrap-text">
                                            {{ $item['name'] }}
                                        </td>
                                        <td class="text-xxs uppercase wrap-text">
                                            {{ $item['color'] }}
                                        </td>
                                        <td class="text-xxs uppercase wrap-text">
                                            {{ $item['size'] }}
                                        </td>
                                        <td class="text-xxs">
                                            {{ $item['box'] }}
                                        </td>
                                        <td class="text-xxs text-right">
                                            {{ $item['quantity'] }}
                                        </td>
                                        <td
                                            class="text-xxs text-right {{ $item['stock_received'] < $item['quantity']
                                                ? 'bg-red-200'
                                                : ($item['stock_received'] > $item['quantity']
                                                    ? 'bg-yellow-200'
                                                    : 'bg-green-300') }}">
                                            @if (!$packingLabel->is_received)
                                                <input type="number"
                                                    wire:key="receiving-quantity-{{ $item['id'] }}-{{ $item['stock_received'] }}"
                                                    wire:change="updateStockInput({{ $index }}, {{ $item['id'] }}, $event.target.value)"
                                                    wire:loading.attr="disabled" wire:target="updateStockInput"
                                                    onwheel="event.preventDefault()"
                                                    onkeydown="if (event.key === 'ArrowUp' || event.key === 'ArrowDown') event.preventDefault()"
                                                    class="form-control receiving-quantity-input" min="0"
                                                    value="{{ $item['stock_received'] }}" />
                                                {{-- <input type="number"
                                                    wire:model="items.{{ $index }}.stock_received"
                                                    class="form-control" min="1" /> --}}
                                            @else
                                                {{ $item['stock_received'] }}
                                            @endif
                                        </td>
                                        @if (!$packingLabel->is_received)
                                            <td class="text-center ">
                                                <button type="button"
                                                    wire:click="increaseStock({{ $index }}, {{ $item['id'] }})"
                                                    wire:loading.attr="disabled" wire:target="increaseStock">
                                                    <i class="fas fa-plus-circle mr-2 text-blue-500"
                                                        title="Add stock"></i></button>
                                                <button type="button"
                                                    wire:click="decreaseStock({{ $index }}, {{ $item['id'] }})"
                                                    wire:loading.attr="disabled" wire:target="decreaseStock">
                                                    <i class="fas fa-minus-circle text-blue-500"
                                                        title="Remove stock"></i></button>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ !$packingLabel->is_received ? 10 : 9 }}" class="text-center py-4 normal-case">
                                            No matching item found in this JKT receiving.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @php
                        $matchingCount = count($this->filteredItems);
                        $lastItemsPage = max(1, (int) ceil($matchingCount / 50));
                    @endphp
                    <div class="flex items-center justify-between mt-3 text-sm text-gray-600">
                        <span>{{ $matchingCount }} items · Page {{ $itemsPage }} of {{ $lastItemsPage }}</span>
                        <div>
                            <button type="button" class="btn btn-secondary" wire:click="changeItemsPage({{ $itemsPage - 1 }})"
                                @disabled($itemsPage <= 1) wire:loading.attr="disabled">Previous</button>
                            <button type="button" class="btn btn-secondary" wire:click="changeItemsPage({{ $itemsPage + 1 }})"
                                @disabled($itemsPage >= $lastItemsPage) wire:loading.attr="disabled">Next</button>
                        </div>
                    </div>
                    <div class="mt-4 text-right">
                        <a href="{{ route('jkt-receivings') }}" class="btn btn-secondary mr-2">Back</a>
                        @if (!$packingLabel->is_received)
                            <button type="button"class="btn btn-primary" wire:click="markAsDone()">Mark as
                                Done</button>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .receiving-quantity-input {
        appearance: textfield;
        -moz-appearance: textfield;
    }

    .receiving-quantity-input::-webkit-inner-spin-button,
    .receiving-quantity-input::-webkit-outer-spin-button {
        margin: 0;
        -webkit-appearance: none;
    }
</style>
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
</script>
