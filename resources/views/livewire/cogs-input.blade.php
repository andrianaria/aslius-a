<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Input COGS on US Receiving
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
                            <x-notification></x-notification>
                            <div class="flex items-center justify-between p-3 mb-4">
                                <div class="flex-grow">
                                    <label for="search" class="block font-medium text-sm text-gray-700 mb-2">Search
                                        Product / Receipt</label>
                                    <input type="text" wire:model="search" id="search"
                                        class="form-input w-full focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text-sm border-gray-300 rounded-md"
                                        placeholder="Enter receipt number...">
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 mb-4">
                                <div class="items-center flex-grow w-full" wire:ignore>
                                    <label for="date_filter" class="block font-medium text-sm text-gray-700 mb-2">Filter
                                        by
                                        Date</label>
                                    <input type="date" wire:model="date_filter" id="date_filter"
                                        class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>
                                <div class="items-center flex-grow w-full" wire:ignore>
                                    <label for="show_all" class="ml-2 block font-medium text-sm text-gray-700"> <input
                                            type="checkbox" wire:model="show_all" id="show_all"
                                            class="form-checkbox text-blue-500">
                                        <span class="ml-2 text-gray-700">Show all products</span></label>

                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 mb-4">
                                <label for="custom_tax_percentage"
                                    class="block font-medium text-sm text-gray-700 mb-2">Update Tax by
                                    Percentage</label>
                                <input type="number" wire:model="custom_tax_percentage" id="custom_tax_percentage"
                                    class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                    placeholder="Enter custom tax percentage..." step="0.01"> <span
                                    class="ml-2">%</span>
                                <button class="btn-primary ml-4"
                                    wire:click.prevent="$emit('confirmation',
                                    {title: 'Are you sure to update all tax in the list?', text: 'All data will be re-calculated',}, 'updateTaxByPercentage')">Update</button>
                            </div>
                            @if ($items->isEmpty())
                                <p class="p-4 text-center">No data available.
                                </p>
                            @else
                                <div
                                    class="flex items-center justify-between p-4 mb-4 bg-blue-500 text-white rounded-lg shadow-lg">
                                    <div class="text-xl font-bold">
                                        Total (Price After Tax) </div>
                                    <div class="text-2xl font-extrabold">
                                        $ {{ number_format($grandTotal, 2, ',', '.') }}</div>
                                </div>
                                <div class="flex items-center justify-between p-3 mb-4">
                                    <div class="border rounded-lg scrollmenu">
                                        <table class="table w-full mb-3">
                                            <thead>
                                                <tr>
                                                    <th class="px-4 py-2">Date</th>
                                                    <th class="px-4 py-2">UPC</th>
                                                    <th class="px-4 py-2">Product</th>
                                                    <th class="px-4 py-2">Qty</th>
                                                    <th class="px-4 py-2">Receipt No.</th>
                                                    <th class="px-4 py-2">Price Before Tax ($)</th>
                                                    <th class="px-4 py-2">Tax ($)</th>
                                                    <th class="px-4 py-2">Price After Tax ($)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($items as $index => $item)
                                                    <tr>
                                                        <td class="border px-4 py-2">
                                                            {{ \Carbon\Carbon::parse($item->purchaseOrder->received_at)->format('d M Y') }}
                                                        </td>
                                                        <td class="border px-4 py-2">{{ $item->product->upc }}</td>
                                                        <td class="border px-4 py-2">
                                                            {{ strtoupper($item->product->category->name) }} -
                                                            {{ strtoupper($item->product->brand->name) }} -
                                                            {{ strtoupper($item->product->name) }}</td>
                                                        <td class="border px-4 py-2">{{ $item->quantity }}</td>
                                                        <td class="border px-4 py-2">
                                                            <input type="text"
                                                                wire:model="receipt_no.{{ $index }}"
                                                                wire:blur="saveCogs({{ $index }})"
                                                                class="form-control" />
                                                        </td>
                                                        <td class="border px-4 py-2">
                                                            <input type="number"
                                                                wire:model="buying_price.{{ $index }}"
                                                                wire:blur="updateBuyingPrice({{ $index }})"
                                                                class="form-control" min="0" step="0.01" />
                                                        </td>
                                                        <td class="border px-4 py-2">
                                                            <input type="number"
                                                                wire:model="buying_tax.{{ $index }}"
                                                                wire:blur="updateBuyingTax({{ $index }})"
                                                                class="form-control" min="0" step="0.01" />
                                                        </td>
                                                        <td class="border px-4 py-2">
                                                            <input type="number"
                                                                wire:model="buying_total.{{ $index }}"
                                                                wire:blur="saveCogs({{ $index }})"
                                                                class="form-control" min="0" step="0.01"
                                                                readonly />
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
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
    document.addEventListener('livewire:load', function() {
        Livewire.hook('message.processed', (message, component) => {
            document.querySelectorAll('input').forEach(input => {
                input.addEventListener('change', function() {
                    let index = this.getAttribute('wire:model').split('.')[1];
                    Livewire.emit('updatedInput', index);
                });
            });
        });
    });
</script>
