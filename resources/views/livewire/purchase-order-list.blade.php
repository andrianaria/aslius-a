<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        US Receiving List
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
                            <div class="flex items-center justify-between p-3 mb-4 mt-8">
                                <div class="flex-grow">
                                    <!-- Search input -->
                                    <input id="searchInput" wire:model="search" type="text"
                                        class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                        placeholder="Search US Receiving..." />
                                </div>
                                <div class="ml-4">
                                    <!-- Add Receiving button -->
                                    <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary">Create
                                        US Receiving</a>
                                </div>
                            </div>

                            <!-- Filter Row -->
                            <div class="flex items-center mb-4 w-full">
                                <!-- Start Date Filter -->
                                <div class="items-center">
                                    <label for="start_date" class="mr-2">Start Date:</label>
                                    <input id="start_date" type="date" wire:model="startDate"
                                        class="form-input w-full rounded-md" />
                                </div>

                                <!-- End Date Filter -->
                                <div class="items-center ml-4">
                                    <label for="end_date" class="mr-2">End Date:</label>
                                    <input id="end_date" type="date" wire:model="endDate"
                                        class="form-input rounded w-full" />
                                </div>


                                <!-- Status Filter -->
                                <div class="items-center ml-4">
                                    <label for="status" class="mr-2">Status:</label>
                                    <select id="status" wire:model="status" class="form-select rounded w-full">
                                        <option value="">All</option>
                                        <option value="published">Published</option>
                                        <option value="draft">Draft</option>
                                    </select>
                                </div>
                            </div>
                            @if (!$orders && $search == '')
                                <p class="p-4 text-center">No data available.
                                </p>
                            @else
                                <div class="mt-4 mb-4">
                                    {{ $orders->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-sm w-full uppercase">
                                        <thead>
                                            <tr>
                                                <th class="w-1/8"><a wire:click="sortBy('id')" href="#">US
                                                        Receiving
                                                        Number</a></th>
                                                <th class="w-1/8"><a wire:click="sortBy('event_id')"
                                                        href="#">Event</a></th>
                                                <th class="w-1/8"><a wire:click="sortBy('created_at')"
                                                        href="#">Date</a></th>
                                                <th class="wrap-text"><a wire:click="sortBy('id')" href="#">Number
                                                        of items</a></th>
                                                <!-- <th class="w-1/8"><a wire:click="sortBy('total_amount')"
                                                        href="#">Total
                                                        value</a></th>-->
                                                <th class="w-1/8"><a wire:click="sortBy('warehouse_id')"
                                                        href="#">Warehouse</a></th>
                                                <th class="w-1/8">Status</th>
                                                <th class="w-1/8">Created By</th>
                                                <th class="w-1/8">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($orders as $order)
                                                <tr>
                                                    <td class="whitespace-no-wrap">{{ $order->order_number }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">
                                                        {{ $order->event ? $order->event->name : '' }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">
                                                        {{ $order->created_at->format('d M Y') }}
                                                    </td>
                                                    <td class="wrap-text text-right">
                                                        {{ $order->purchase_order_items_sum_quantity }}
                                                    </td>
                                                    <!-- <td class="whitespace-no-wrap text-center">
                                                        $ {{ number_format($order->total_amount, 2, ',', '.') }}
                                                    </td>-->
                                                    <td class="whitespace-no-wrap text-center">
                                                        {{ $order->warehouse->name }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-center">
                                                        @if ($order->is_published)
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-green-500 text-white">Published</span>
                                                        @else
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-red-500 text-white">Draft</span>
                                                        @endif
                                                    </td>
                                                    <td class="whitespace-no-wrap text-center">
                                                        {{ $order->createdByUser->name }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-center">
                                                        @if (!$order->is_published)
                                                            <a href="{{ route('purchase-orders.create', ['order_id' => $order->id]) }}"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer mr-2">
                                                                <i class="fas fa-edit" title="Edit"></i>
                                                            </a>
                                                            <a wire:click.prevent="$emit('confirmDelete', {{ $order->id }},
                                                                {text: 'US Receiving will be published and stock will be added.',
                                                                confirmButtonText: 'Yes',}, 'markAsPublished')"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer mr-2">
                                                                <i class="fas fa-bolt " title="Publish"></i>
                                                            </a>
                                                            <a class="text-red-600 hover:text-red-800 ml-2 cursor-pointer"
                                                                wire:click.prevent="$emit('confirmDelete', {{ $order->id }},
                                                            {text: 'US Receiving will be permanently deleted!',
                                                            confirmButtonText: 'Delete!',}, 'deletePurchaseOrder')">
                                                                <i class="fas fa-trash-alt" title="Delete"></i>
                                                            </a>
                                                        @else
                                                            <a href="{{ route('purchase-orders.create', ['order_id' => $order->id]) }}"
                                                                class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                <i class="fas fa-eye" title="View"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    {{ $orders->links() }} <!-- Display pagination links -->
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
    document.addEventListener("DOMContentLoaded", function() {
        // Set focus on the search input field when the page loads
        document.getElementById("searchInput").focus();
    });
</script>
