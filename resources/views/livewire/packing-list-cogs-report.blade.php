<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Packing List (COGS Summary)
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
                            {{-- <livewire:packing-label-list /> --}}

                            <div class="flex items-center justify-between p-3 mb-4 mt-8">
                                <div class="flex-grow">
                                    <!-- Search input -->
                                    <input id="searchInput" wire:model="search" type="text"
                                        class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                        placeholder="Search for Packing List..." />
                                </div>
                            </div>

                            <!-- Filter Row -->
                            <div class="flex items-center mb-4 w-full">
                                <!-- Start Date Filter -->
                                <div class="items-center">
                                    <label for="start_date" class="mr-2">Start date:</label>
                                    <input id="start_date" type="date" wire:model="startDate"
                                        class="form-input w-full rounded-md" />
                                </div>

                                <!-- End Date Filter -->
                                <div class="items-center ml-4">
                                    <label for="end_date" class="mr-2">End date:</label>
                                    <input id="end_date" type="date" wire:model="endDate"
                                        class="form-input rounded w-full" />
                                </div>

                                <div class="flex items-center justify-between p-3">
                                    <div class="w-1/3 flex-grow">
                                        {{-- <label for="showUnconfirmed" class="inline-flex items-center">
                                        <input id="showUnconfirmed" wire:model="showUnconfirmed" type="checkbox"
                                            class="form-checkbox text-blue-500">
                                        <span class="ml-2 text-gray-700">Show Unconfirmed Down Payments Only</span>
                                    </label> --}}
                                        <label for="status" class="mr-2">Status:</label>
                                        <select id="status" wire:model="status"
                                            class="form-select rounded w-full uppercase">
                                            <option value="">All</option>
                                            <option value="paid">Paid</option>
                                            <option value="unpaid">Unpaid</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            @if (!$packingLabels && $search == '')
                                <p class="p-4 text-center">No data available.</p>
                            @else
                                <div class="mt-4 mb-4">
                                    {{ $packingLabels->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-sm w-full uppercase">
                                        <thead>
                                            <tr>
                                                <th class="w-1/7"><a wire:click="sortBy('id')" href="#">Packing
                                                        List Number</a></th>
                                                <th class="w-1/7">Status</th>
                                                <th class="w-1/7"><a wire:click="sortBy('created_at')"
                                                        href="#">Date</a></th>
                                                <th class="w-1/7"># Boxes</th>
                                                <th class="w-1/7">Qty</th>
                                                {{-- <th class="w-1/7">Total Before Tax</th>
                                                <th class="w-1/7">Total Tax</th> --}}
                                                <th class="w-1/7">Total After Tax</th>
                                                <th class="w-1/7">Conversion Rate</th>
                                                <th class="w-1/7">Total COGS (IDR)</th>
                                                <th class="w-1/7"><a href="#">Action</a></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($packingLabels as $packingLabel)
                                                <tr>
                                                    <td class="whitespace-no-wrap">
                                                        {{ $packingLabel->packing_label_number }}
                                                        {{-- @if (isset($incompleteCogs[$packingLabel->id]) && $incompleteCogs[$packingLabel->id])
                                                            <br />
                                                            <a href="{{ route('cogs-input') }}"
                                                                class="underline text-blue-500">Click here</a> <span
                                                                class="text-red-500">to complete the COGS data for
                                                                this packing list.</span>
                                                        @endif --}}
                                                    </td>
                                                    <td class="whitespace-no-wrap">
                                                        @if ($packingLabel->is_paid)
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-green-500 text-white">Paid</span>
                                                        @else
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-red-500 text-white">Unpaid</span>
                                                        @endif
                                                    </td>
                                                    <td class="whitespace-no-wrap">
                                                        {{ $packingLabel->created_at->format('d M Y') }}</td>
                                                    <td class="whitespace-no-wrap text-center">
                                                        {{ $packingLabel->box_count }}</td>
                                                    <td class="whitespace-no-wrap text-right">
                                                        {{ $packingLabel->packing_label_items_sum_quantity ?? 0 }}</td>
                                                    </td>
                                                    {{-- <td class="whitespace-no-wrap text-right">
                                                        {{ $packingLabel->packing_label_items_sum_subtotal_cogs ?? 0 }}
                                                    </td>
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right">
                                                        {{ $packingLabel->packing_label_items_sum_total_tax ?? 0 }}</td>
                                                    </td> --}}
                                                    <td class="whitespace-no-wrap text-right"> $
                                                        {{ number_format($packingLabel->total_cogs, 2, ',', '.') ?? 0 }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right"> Rp.
                                                        {{ number_format($packingLabel->conversion_rate, 2, ',', '.') ?? 0 }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right"> Rp
                                                        {{ number_format($packingLabel->total_cogs * $packingLabel->conversion_rate, 2, ',', '.') ?? 0 }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-center">
                                                        <a href="{{ route('packing-labels.cogs-report', ['id' => $packingLabel->id]) }}"
                                                            class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                            <i class="fas fa-eye mr-2" title="View"></i>
                                                        </a>
                                                        @if (!$packingLabel->is_paid && !$incompleteCogs[$packingLabel->id])
                                                            <button type="button"
                                                                wire:click="$emit('openModal', 'pay-packing-list-modal', {{ json_encode(['packingLabelId' => $packingLabel->id]) }})"
                                                                class="btn text-blue-600 hover:text-blue-800 cursor-pointer"><i
                                                                    class="fas fa-money-bill mr-2"
                                                                    title="Pay"></i></button>
                                                        @endif

                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $packingLabels->links() }} <!-- Display pagination links -->
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
