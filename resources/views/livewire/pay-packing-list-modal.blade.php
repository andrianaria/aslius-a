<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-2">
                Pay Packing List
            </h2>

            <div class="p-2">
                <div class="mb-4">
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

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
                            <th>Total Before Tax:</th>
                            <td class="text-right">$ {{ number_format($packingLabel->subtotal_cogs, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Total Tax:</th>
                            <td class="text-right">$ {{ number_format($packingLabel->total_tax, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Total After Tax:</th>
                            <td class="text-right">$ {{ number_format($packingLabel->total_cogs, 2) }}</td>
                        </tr>
                        <tr>
                            <th for="conversionRate">Conversion Rate:</th>
                            <td class="text-right"><input type="number" id="conversionRate"
                                    wire:model="conversionRate"></td>
                        </tr>
                        <tr>
                            <th>Total in IDR:</th>
                            <td class="text-right">Rp. {{ number_format($totalInIDR, 2) }}</td>
                        </tr>
                    </table>
                </div>
                <div class="footer mt-4 text-right">
                    <button type="button" class="btn btn-secondary" wire:click="$emit('closeModal')">Back</button>
                    <button type="button" class="ml-2 btn btn-primary" wire:click="markAsPaid">Mark as Paid</button>
                </div>
            </div>
        </div>
    </div>
</div>
