<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Packing List COGS Report Detail') }}
    </h2>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
            <x-notification></x-notification>

            <div class="mb-4">
                @if ($packingLabel->status == 'pending')
                    <span class="rounded-full px-2 py-1 bg-red-500 text-white">Pending</span>
                @elseif($packingLabel->status == 'shipped')
                    <span class="rounded-full px-2 py-1 bg-green-500 text-white">Shipped</span>
                @endif
                @if ($packingLabel->is_paid)
                    <span class="rounded-full px-2 py-1 bg-green-500 text-white">Paid</span>
                @elseif($packingLabel->status == 'shipped')
                    <span class="rounded-full px-2 py-1 bg-red-500 text-white">Unpaid</span>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-4">
                <table class="table table-striped w-full">
                    <tr>
                        <th>Packing Label Number:</th>
                        <td class="text-right">{{ $packingLabel->packing_label_number }}</td>
                    </tr>
                    <tr>
                        <th>Shipping Tracking Number:</th>
                        <td class="text-right">{{ $packingLabel->shipping_tracking_number }}</td>
                    </tr>
                    <tr>
                        <th>Logistics Name:</th>
                        <td class="text-right">{{ $packingLabel->logistics_name }}</td>
                    </tr>
                    <tr>
                        <th>Shipping Price:</th>
                        <td class="text-right">$ {{ number_format($packingLabel->shipping_price, 2) }}</td>
                    </tr>
                </table>
            </div>

            <hr />

            <label class="mt-3 block font-medium text-sm text-gray-700 mb-2">Products</label>
            <div class="border rounded-lg scrollmenu">
                <table class="table w-full mb-3 uppercase">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">UPC</th>
                            <th class="px-4 py-2">Category</th>
                            <th class="px-4 py-2">Brand</th>
                            <th class="px-4 py-2">Description</th>
                            <th class="px-4 py-2">Color</th>
                            <th class="px-4 py-2">Size</th>
                            <th class="px-4 py-2">Box</th>
                            <th class="px-4 py-2">Quantity</th>
                            <th class="px-4 py-2">US Price Tag</th>
                            <th class="px-4 py-2">Subtotal COGS</th>
                            <th class="px-4 py-2">Total Tax</th>
                            <th class="px-4 py-2">Total COGS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $index => $item)
                            <tr>
                                <td class="border px-4 py-2">{{ $item['upc'] }}</td>
                                <td class="border px-4 py-2 uppercase">{{ $item['category'] }}</td>
                                <td class="border px-4 py-2 uppercase">{{ $item['brand'] }}</td>
                                <td class="border px-4 py-2 uppercase">{{ $item['name'] }}</td>
                                <td class="border px-4 py-2 uppercase">{{ $item['color'] }}</td>
                                <td class="border px-4 py-2 uppercase">{{ $item['size'] }}</td>
                                <td class="border px-4 py-2">{{ $item['box'] }}</td>
                                <td class="border px-4 py-2">{{ $item['quantity'] }}</td>
                                <td class="border px-4 py-2 text-right">$ {{ number_format($item['us_price_tag'], 2) }}
                                </td>
                                <td class="border px-4 py-2 text-right">
                                    @if ($access && !$packingLabel->is_paid)
                                        <input wire:model="items.{{ $index }}.subtotal_cogs" type="text"
                                            id="subtotal_cogs" name="subtotal_cogs"
                                            class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @else
                                        $ {{ number_format($item['subtotal_cogs'], 2) }}
                                    @endif
                                </td>
                                <td class="border px-4 py-2 text-right">
                                    @if ($access && !$packingLabel->is_paid)
                                        <input wire:model="items.{{ $index }}.total_tax" type="text"
                                            id="total_tax" name="total_tax"
                                            class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @else
                                        $ {{ number_format($item['total_tax'], 2) }}
                                    @endif
                                </td>
                                <td class="border px-4 py-2 text-right">
                                    $ {{ number_format($item['total_cogs'], 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <label for="conversion_rate" class="block font-medium text-sm text-gray-700 mb-2">Conversion Rate (USD
                    to IDR)</label>
                @if ($packingLabel->is_paid)
                    Rp. {{ number_format($conversion_rate, 2) }}
                @else
                    <input type="text" name="conversion_rate" id="conversion_rate" value="{{ $conversion_rate }}"
                        wire:model="conversion_rate" wire:blur="calculateTotalIDR"
                        class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                @endif
            </div>

            <hr />

            <div class="mt-4">
                <table class="table w-full mb-3">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">Subtotal COGS (USD)</th>
                            <th class="px-4 py-2">Total Tax (USD)</th>
                            <th class="px-4 py-2">Total COGS (USD)</th>
                            {{-- <th class="px-4 py-2">Conversion Rate</th> --}}
                            <th class="px-4 py-2">Total COGS (IDR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border px-4 py-2 text-right">
                                $ {{ number_format($subtotal_cogs, 2) }}
                            </td>
                            <td class="border px-4 py-2 text-right">
                                $ {{ number_format($total_tax, 2) }}
                            </td>
                            <td class="border px-4 py-2 text-right">
                                $ {{ number_format($total_cogs, 2) }}
                            </td>
                            {{-- <td class="border px-4 py-2">
                                @if ($packingLabel->is_paid)
                                    Rp. {{ $conversion_rate }}
                                @else
                                    <input type="number" id="conversionRate" wire:model="conversionRate">
                                @endif
                            </td> --}}
                            <td class="border px-4 py-2 text-right">Rp.
                                {{ number_format($total_cogs_in_idr, 2, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 text-right">
                <a href="{{ route('packing-list-cogs-report') }}" class="btn btn-secondary mr-2">Back</a>
                @if (!$packingLabel->is_paid)
                    <button type="button" wire:click="markAsPaid" class="btn btn-primary">Mark as Paid</button>
                @endif
            </div>
        </div>
    </div>
</div>
