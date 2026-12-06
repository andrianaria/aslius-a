<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Dev Sales Order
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

                            <div class="mb-6">
                                <input id="devSalesOrderSearch" wire:model.debounce.300ms="search" type="text"
                                    class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                    placeholder="Search Sales Order Number..." />
                            </div>

                            <div class="mt-4 mb-4">
                                {{ $orders->links() }}
                            </div>

                            <div class="border rounded-lg scrollmenu">
                                <table class="table text-xs uppercase">
                                    <thead>
                                        <tr>
                                            <th>Sales Order Number</th>
                                            <th>Date</th>
                                            <th>Event</th>
                                            <th>Customer</th>
                                            <th>Payments</th>
                                            <th>Last Payment Date</th>
                                            <th>Canceled</th>
                                            <th>Paid</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($orders as $order)
                                            <tr>
                                                <td class="whitespace-nowrap">
                                                    <a href="{{ route('sales-orders.create', ['order_id' => $order->id, 'event_id' => $order->event_id]) }}"
                                                        class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                        {{ $order->sales_order_number }}
                                                    </a>
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    {{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('d M Y') : '-' }}
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    {{ strtoupper(optional($order->event)->name ?? '-') }}
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    {{ strtoupper(optional($order->customer)->name ?? '-') }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $order->payments_count }}
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    {{ $order->payments_max_payment_date ? \Carbon\Carbon::parse($order->payments_max_payment_date)->format('d M Y') : '-' }}
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" {{ $order->is_canceled ? 'checked' : '' }}
                                                        wire:click="toggleCanceled({{ $order->id }})"
                                                        class="form-checkbox text-blue-500">
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" {{ $order->is_paid ? 'checked' : '' }}
                                                        wire:click="togglePaid({{ $order->id }})"
                                                        class="form-checkbox text-blue-500">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger text-xs"
                                                        onclick="if (!confirm('Delete the latest payment for this sales order?')) { event.stopImmediatePropagation(); return false; }"
                                                        wire:click="deleteLastPayment({{ $order->id }})">
                                                        Delete Last Payment
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center py-4">No sales order found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                {{ $orders->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
