<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        JKT Receiving List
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
                            @if (session('error'))
                                <div class="mb-4">
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                </div>
                            @endif

                            <x-confirmation></x-confirmation>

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
                                    Or&nbsp;
                                    <a href="{{ route('jkt-receivings.process', ['packingLabelId' => 0]) }}"
                                        class="btn btn-primary">Create New JKT Receiving</a>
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
                                    <table class="table text-sm w-full uppercase">
                                        <thead>
                                            <tr>
                                                <th class="w-1/7"><a wire:click="sortBy('id')" href="#">Packing
                                                        List Number</a></th>
                                                <th class="w-1/7"><a wire:click="sortBy('created_at')"
                                                        href="#">Date</a></th>
                                                <th class="w-1/7">Note</th>
                                                <th class="w-1/7">Quantity</th>
                                                <th class="w-1/7">Received</th>
                                                <th class="w-1/7">Receiving Status</th>
                                                <th class="w-1/7"><a href="#">Action</a></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($packingLabels as $packingLabel)
                                                <tr>
                                                    <td class="whitespace-no-wrap">
                                                        {{ $packingLabel->packing_label_number }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">
                                                        {{ $packingLabel->created_at->format('d M Y') }}</td>
                                                    <td class="whitespace-no-wrap">
                                                        {{ $packingLabel->remarks }}</td>
                                                    <td class="whitespace-no-wrap" style="text-align:right;">
                                                        {{ number_format($packingLabel->packing_label_items_sum_quantity, 0, ',', '.') }}
                                                    </td>
                                                    <td class="whitespace-no-wrap" style="text-align:right;">
                                                        {{ number_format($packingLabel->packing_label_items_sum_stock_received, 0, ',', '.') }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">
                                                        @if ($packingLabel->is_received)
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-green-500 text-white">Done</span>
                                                        @else
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-red-500 text-white">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td class="whitespace-no-wrap text-center">
                                                        @if (!$packingLabel->is_received)
                                                            <a href="{{ route('jkt-receivings.process', ['packingLabelId' => $packingLabel->id]) }}"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer"
                                                                rel="noopener noreferrer">
                                                                <i class="fas fa-edit mr-2"
                                                                    title="Process Receiving"></i>
                                                            </a>
                                                        @else
                                                            <a href="{{ route('jkt-receivings.process', ['packingLabelId' => $packingLabel->id]) }}"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer"
                                                                rel="noopener noreferrer">
                                                                <i class="fas fa-eye mr-2" title="View Receiving"></i>
                                                            </a>
                                                        @endif
                                                        @if ((float) ($packingLabel->packing_label_items_sum_quantity ?? 0) === 0.0
                                                                && (float) ($packingLabel->packing_label_items_sum_stock_received ?? 0) === 0.0)
                                                            <button type="button"
                                                                wire:click.prevent="$emit('confirmation',
                                                                    { text: 'This empty JKT receiving will be deleted permanently!', confirmButtonText: 'Delete!' },
                                                                    'deleteZeroQuantityReceiving', {{ $packingLabel->id }})"
                                                                class="text-red-600 hover:text-red-800 cursor-pointer"
                                                                title="Delete empty JKT receiving">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        @endif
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
