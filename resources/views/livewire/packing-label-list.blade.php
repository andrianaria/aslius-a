<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Packing List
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

                                <div class="ml-4">
                                    <!-- Add Packing List button -->
                                    <a href="{{ route('packing-labels.create') }}" class="btn btn-primary">Create
                                        Packing List</a>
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
                            </div>

                            @if (!$packingLabels && $search == '')
                                <p class="p-4 text-center">No data available.</p>
                            @else
                                <div class="mt-4 mb-4">
                                    {{ $packingLabels->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-xs w-full uppercase">
                                        <thead>
                                            <tr>
                                                <th class="text-xxs wrap-text"><a wire:click="sortBy('id')"
                                                        href="#">Packing
                                                        List Number</a></th>
                                                <th class="text-xxs wrap-text"><a wire:click="sortBy('shipping_date')"
                                                        href="#">Shipping
                                                        Date</a></th>
                                                <th class="text-xxs wrap-text"><a wire:click="sortBy('eta')"
                                                        href="#">Arrival
                                                        Date</a></th>
                                                <th class="text-xxs wrap-text">Shipping Tracking Number</th>
                                                <th class="text-xxs wrap-text"># Boxes</th>
                                                <th class="text-xxs wrap-text">Qty</th>
                                                <th class="text-xxs wrap-text">Logistics Name</th>
                                                <th class="text-xxs wrap-text">Status</th>
                                                <th class="text-xxs wrap-text">Shipping Cost</th>
                                                <th class="text-xxs wrap-text"><a href="#">Action</a></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($packingLabels as $packingLabel)
                                                @php
                                                    $isHighlighted =
                                                        !$packingLabel->is_received &&
                                                        $packingLabel->created_at->lt(
                                                            \Carbon\Carbon::now()->subWeeks(2),
                                                        ) &&
                                                        $packingLabel->status == 'shipped';
                                                @endphp
                                                <tr class="{{ $isHighlighted ? 'bg-red-200' : '' }}">
                                                    <td class="text-xxs wrap-text">
                                                        {{ $packingLabel->packing_label_number }}</td>
                                                    <td class="text-xxs whitespace-no-wrap">
                                                        {{ $packingLabel->shipping_date ? \Carbon\Carbon::parse($packingLabel->shipping_date)->format('d M Y') : '' }}
                                                    </td>
                                                    <td class="text-xxs whitespace-no-wrap">
                                                        {{ $packingLabel->eta ? \Carbon\Carbon::parse($packingLabel->eta)->format('d M Y') : '' }}
                                                    </td>
                                                    <td class="text-xxs wrap-text">
                                                        {{ $packingLabel->shipping_tracking_number }}</td>
                                                    <td class="text-xxs text-center">
                                                        {{ $packingLabel->total_box }}</td>
                                                    <td class="text-xxs text-right">
                                                        {{ $packingLabel->packing_label_items_sum_quantity ?? 0 }}</td>
                                                    <td class="text-xxs wrap-text">{{ $packingLabel->logistics_name }}
                                                    </td>
                                                    <td class="text-xxs whitespace-no-wrap">
                                                        @if ($packingLabel->status == 'pending')
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-red-500 text-white">Pending</span>
                                                        @elseif($packingLabel->status == 'shipped')
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-green-500 text-white">Shipped</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-xxs whitespace-no-wrap text-right">Rp.
                                                        {{ number_format($packingLabel->shipping_price, 2, ',', '.') }}
                                                    </td>
                                                    <td class="text-xxs whitespace-no-wrap text-center">
                                                        @if ($packingLabel->status == 'pending')
                                                            <a href="{{ route('packing-labels.create', ['packingLabelId' => $packingLabel->id]) }}"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                <i class="fas fa-edit mr-2" title="View"></i>
                                                            </a>
                                                        @elseif($packingLabel->status == 'shipped')
                                                            <a href="{{ route('packing-labels.create', ['packingLabelId' => $packingLabel->id]) }}"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                <i class="fas fa-eye mr-2" title="View"></i>
                                                            </a>
                                                        @endif

                                                        <a href="{{ route('packing-labels.print-label', ['packingLabelId' => $packingLabel->id]) }}"
                                                            class="text-blue-600 hover:text-blue-800 cursor-pointer"
                                                            target="_blank" rel="noopener noreferrer">
                                                            <i class="fas fa-print" title="Print label"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table> {{ $packingLabels->links() }} <!-- Display pagination links -->
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
