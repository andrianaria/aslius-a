<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Sales Order List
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

                            <div class="mt-8 mb-6 space-y-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex-grow">
                                        <input id="searchInput" wire:model="search" type="text"
                                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                            placeholder="Search Sales Order..." />
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="{{ route('sales-orders.create', ['event_id' => $event_id]) }}"
                                            class="btn btn-primary whitespace-nowrap">Create Sales Order</a>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                                    <div>
                                        <label for="start_date"
                                            class="block text-sm font-medium text-gray-700 mb-2">Start date</label>
                                        <input id="start_date" type="date" wire:model="startDate"
                                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" />
                                    </div>

                                    <div>
                                        <label for="end_date"
                                            class="block text-sm font-medium text-gray-700 mb-2">End date</label>
                                        <input id="end_date" type="date" wire:model="endDate"
                                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" />
                                    </div>

                                    <div wire:ignore>
                                        <label for="event_id"
                                            class="block text-sm font-medium text-gray-700 mb-2">Event</label>
                                        <select id="event_id" wire:model="event_id"
                                            class="form-select focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md uppercase">
                                            <option value="">All</option>
                                            @foreach ($events as $event)
                                                <option value="{{ $event->id }}">{{ $event->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label for="status"
                                            class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                        <select id="status" wire:model="status"
                                            class="form-select focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                            <option value="">All</option>
                                            <option value="paid">Paid</option>
                                            <option value="partial">Partially Paid</option>
                                            {{-- <option value="partialNotConfirmed">Partially Paid & DP Not Confirmed</option> --}}
                                            <option value="unpaid">Unpaid</option>
                                            <option value="cancelled">Cancelled</option>
                                            <option value="installmentDue">Installment Due</option>
                                            {{-- <option value="allPulled">All Stock Pulled</option> --}}
                                            {{-- <option value="pulledButNotPrinted">Stock Pulled But Not Printed</option> --}}
                                            {{-- <option value="pulledAndPrinted">Stock Pulled & Printed</option> --}}
                                            <option value="notYetPulled">Not Yet Pulled</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="sales_type"
                                            class="block text-sm font-medium text-gray-700 mb-2">Order type</label>
                                        <select id="sales_type" wire:model="salesType"
                                            class="form-select focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                            <option value="">All</option>
                                            @foreach ($salesTypes as $type)
                                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div wire:ignore>
                                        <label for="user_id"
                                            class="block text-sm font-medium text-gray-700 mb-2">User</label>
                                        <select id="user_id" wire:model="userId"
                                            class="form-select focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                            <option value="">All</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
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
                                    <div class="table-responsive">
                                        <table class="table text-xs uppercase">
                                            <thead>
                                                <tr class="">
                                                    <th></th>
                                                    <th class=""><a wire:click="sortBy('barcode')"
                                                            href="#">Action</a>
                                                    </th>
                                                    <th class=""><a wire:click="sortBy('id')" href="#">Sales
                                                            Order Number</a></th>
                                                    <th class="status-column">Status</th>
                                                    <th class=""><a wire:click="sortBy('order_date')"
                                                            href="#">Date</a></th>
                                                    <th class=""><a wire:click="sortBy('event_id')"
                                                            href="#">Event</a>
                                                    </th>
                                                    <th class=""><a wire:click="sortBy('customer_id')"
                                                            href="#">Customer</a></th>
                                                    <th class=""><a href="#">Phone Number</a></th>
                                                    <th class=""><a wire:click="sortBy('sales_type_id')"
                                                            href="#">Order
                                                            type</a></th>
                                                    <th class="wrap-text"><a href="#">Quantity of
                                                            Items</a></th>
                                                    <th class=""><a wire:click="sortBy('total_amount')"
                                                            href="#">Total
                                                            Order</a></th>
                                                    <th class="wrap-text"><a wire:click="sortBy('down_payment')"
                                                            href="#">Down Payment</a></th>
                                                    <th class="wrap-text"><a wire:click="sortBy('down_payment')"
                                                            href="#">Down Payment Date</a></th>
                                                    <th class="wrap-text"><a wire:click="sortBy('down_payment')"
                                                            href="#">Transfer Account Name</a></th>
                                                    <th class=""><a href="#">Remaining
                                                            Bill</a></th>
                                                    <th class=""><a wire:click="sortBy('created_by')">Created
                                                            by</a></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($orders as $order)
                                                    <tr>
                                                        <td>
                                                            <button wire:click="toggleAccordion({{ $order->id }})">
                                                                @if (!empty($accordionOpen[$order->id]))
                                                                    <i class="fas fa-chevron-down"></i>
                                                                    <!-- Accordion is open -->
                                                                @else
                                                                    <i class="fas fa-chevron-right"></i>
                                                                    <!-- Accordion is closed -->
                                                                @endif
                                                            </button>
                                                        </td>
                                                        <td class="whitespace-no-wrap text-center">
                                                            @if (!$order->is_canceled)
                                                                @if ($order->is_paid)
                                                                    <a href="{{ route('sales-orders.create', ['order_id' => $order->id, 'event_id' => $order->event_id]) }}"
                                                                        class="text-blue-600 hover:text-blue-800 cursor-pointer mr-2">
                                                                        <i class="fas fa-eye" title="View"></i>
                                                                    </a>
                                                                @else
                                                                    <a href="{{ route('sales-orders.create', ['order_id' => $order->id, 'event_id' => $order->event_id]) }}"
                                                                        class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                        <i class="fas fa-edit" title="Edit"></i>
                                                                    </a>
                                                                @endif
                                                                @if ($order->downPaymentConfirmed)
                                                                    <a href="{{ route('sales-orders.print-label', ['salesOrderId' => $order->id]) }}"
                                                                        class="text-blue-600 hover:text-blue-800 cursor-pointer"
                                                                        target="_blank" rel="noopener noreferrer">
                                                                        <i class="fas fa-print"
                                                                            title="Print label"></i>
                                                                    </a>
                                                                @endif
                                                                {{-- @if (!$order->is_paid) --}}
                                                                <a href="{{ route('sales-orders.payment', ['sales_order_id' => $order->id, 'event_id' => $order->event_id]) }}"
                                                                    class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                    <i class="fas fa-money-bill"
                                                                        title="{{ $order->is_paid ? 'Payment History' : 'Pay' }}"></i>
                                                                </a>
                                                                {{-- @endif --}}
                                                            @else
                                                                <a href="{{ route('sales-orders.create', ['order_id' => $order->id, 'event_id' => $order->event_id]) }}"
                                                                    class="text-blue-600 hover:text-blue-800 cursor-pointer mr-2">
                                                                    <i class="fas fa-eye" title="View"></i>
                                                                </a>
                                                            @endif
                                                        </td>
                                                        <td class="whitespace-nowrap uppercase">
                                                            {{ $order->sales_order_number }}
                                                        </td>
                                                        <td class="status-column">
                                                            @if ($order->is_canceled)
                                                                <span
                                                                    class="rounded-full px-2 py-1 bg-gray-800 text-white">Cancelled</span>
                                                                @if ($order->isRefunded)
                                                                    <span
                                                                        class="rounded-full px-2 py-1 bg-blue-500 text-white">Refunded</span>
                                                                @endif
                                                            @else
                                                                @if ($order->is_paid)
                                                                    <span
                                                                        class="rounded-full px-2 py-1 bg-green-500 text-white">Paid</span>
                                                                @else
                                                                    @if ($order->totalPayments() > 0)
                                                                        <span
                                                                            class="rounded-full px-2 py-1 bg-yellow-500 text-white">Partially
                                                                            Paid</span>
                                                                        @if ($order->downPaymentConfirmed)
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
                                                        <td class="whitespace-nowrap">
                                                            {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}
                                                        </td>
                                                        <td class="whitespace-nowrap uppercase">
                                                            {{ $order->event->name }}</td>
                                                        <td class="whitespace-nowrap uppercase">
                                                            {{ $order->customer->name }}
                                                        </td>
                                                        <td class="whitespace-nowrap text-center uppercase">
                                                            {{ substr($order->phone_number, -4) }}
                                                        </td>
                                                        <td class="whitespace-nowrap text-center uppercase">
                                                            {{ $order->salesType->name }}
                                                        </td>
                                                        <td class="whitespace-nowrap text-right">
                                                            {{ $order->sales_order_items_sum_quantity }}
                                                        </td>
                                                        <td class="whitespace-nowrap text-right">
                                                            Rp. {{ number_format($order->total_amount, 2, ',', '.') }}
                                                        </td>
                                                        <td class="whitespace-nowrap text-right">
                                                            Rp.
                                                            {{ number_format($order->downPaymentAmount, 2, ',', '.') }}
                                                        </td>
                                                        <td class="whitespace-nowrap text-center">
                                                            @if ($order->downPaymentDate)
                                                                {{ \Carbon\Carbon::parse($order->downPaymentDate)->format('d M Y') }}
                                                            @endif
                                                        </td>
                                                        <td class="whitespace-nowrap text-center uppercase">
                                                            {{ $order->downPaymentAccountName }}
                                                        </td>
                                                        <td class="whitespace-nowrap text-right">
                                                            Rp.
                                                            {{ number_format($order->remainingBill(), 2, ',', '.') }}
                                                            @if ($order->due_date)
                                                                <br />
                                                                Due date :
                                                                {{ date('d M Y', strtotime($order->due_date)) }}
                                                            @endif
                                                        </td>

                                                        <td>{{ $order->createdByUser->name }}</td>

                                                    </tr>
                                                    @if (!empty($accordionOpen[$order->id]) && $order->salesOrderItems->count() > 0)
                                                        <tr>
                                                            <td colspan="100%">
                                                                <div>
                                                                    <table class="w-1/2 uppercase">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>
                                                                                    <a
                                                                                        wire:click="changeSorting({{ $order->id }}, 'category')">
                                                                                        Category</a>
                                                                                </th>
                                                                                <th> <a
                                                                                        wire:click="changeSorting({{ $order->id }}, 'brand')">
                                                                                        Brand </a></th>
                                                                                <th>
                                                                                    <a
                                                                                        wire:click="changeSorting({{ $order->id }}, 'name')">
                                                                                        Description</a>
                                                                                </th>
                                                                                <th>
                                                                                    <a
                                                                                        wire:click="changeSorting({{ $order->id }}, 'color')">
                                                                                        Color </a>
                                                                                </th>
                                                                                <th>
                                                                                    <a
                                                                                        wire:click="changeSorting({{ $order->id }}, 'size')">
                                                                                        Size</a>
                                                                                </th>
                                                                                <th>
                                                                                    <a
                                                                                        wire:click="changeSorting({{ $order->id }}, 'quantity')">
                                                                                        Qty</a>
                                                                                </th>
                                                                                <th>
                                                                                    <a
                                                                                        wire:click="changeSorting({{ $order->id }}, 'price')">
                                                                                        Price</a>
                                                                                </th>
                                                                                <th>
                                                                                    <a
                                                                                        wire:click="changeSorting({{ $order->id }}, 'total_amount')">
                                                                                        Total</a>
                                                                                </th>
                                                                                <th>
                                                                                    Notes
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($order->salesOrderItems as $item)
                                                                                @if ($item->salesOrder && !$item->salesOrder->is_canceled)
                                                                                    <tr>
                                                                                        <td class="uppercase">
                                                                                            {{ $item->product->category->name }}
                                                                                        </td>
                                                                                        <td class="uppercase">
                                                                                            {{ $item->product->brand->name }}
                                                                                        </td>
                                                                                        <td class="uppercase">
                                                                                            {{ $item->product->name }}
                                                                                        </td>
                                                                                        <td>{{ $item->product->color }}
                                                                                        <td class="text-right">
                                                                                            {{ $item->product->size }}
                                                                                        </td>
                                                                                        <td>{{ $item->quantity }}
                                                                                        <td>Rp.
                                                                                            {{ number_format($item->price, 2, ',', '.') }}
                                                                                        </td>
                                                                                        <td>Rp.
                                                                                            {{ number_format($item->total_amount, 2, ',', '.') }}
                                                                                        </td>
                                                                                        <td class="wrap-text text-xxs">
                                                                                            @if ($editingNotesId === $item->id)
                                                                                                <input type="text"
                                                                                                    class="form-control uppercase"
                                                                                                    wire:model.defer="editedNotes"
                                                                                                    id="notes"
                                                                                                    wire:blur="updateNotes({{ $item->id }})">
                                                                                            @else
                                                                                                {{ $item->notes }}
                                                                                                <button type = "button"
                                                                                                    wire:click.prevent="editNotes({{ $item->id }})"
                                                                                                    class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                                                    <i
                                                                                                        class="fas fa-edit"></i>
                                                                                                </button>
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
                                        </table>
                                    </div>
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
<script>
    document.addEventListener('rollrock:ready', function() {
        $('#event_id').select2().on('change', function() {
            @this.set('event_id', $(this).val());
        });
        $('#user_id').select2().on('change', function() {
            @this.set('userId', $(this).val());
        });
    });
</script>
