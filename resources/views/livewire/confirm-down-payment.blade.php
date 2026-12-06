<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Confirm Payment
    </h2>
</x-slot>
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <x-notification></x-notification>
            <x-confirmation></x-confirmation>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-6">
                            <div class="flex items-center justify-between p-3">
                                <div class="w-full flex-grow">
                                    <!-- Search input -->
                                    <input id="searchInput" wire:model="search" type="text"
                                        class="form-input w-full focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text- border-gray-300 rounded-md"
                                        placeholder="Search Payment..." />
                                </div>

                            </div>
                            <div class="flex items-center justify-between p-3">
                                <div class="w-1/3 flex-grow">
                                    {{-- <label for="showUnconfirmed" class="inline-flex items-center">
                                    <input id="showUnconfirmed" wire:model="showUnconfirmed" type="checkbox"
                                        class="form-checkbox text-blue-500">
                                    <span class="ml-2 text-gray-700">Show Unconfirmed Down Payments Only</span>
                                </label> --}}
                                    <label for="status" class="mr-2">Status:</label>
                                    <select id="status" wire:model="status" class="form-select rounded w-full">
                                        <option value="">All</option>
                                        <option value="confirmed">Confirmed</option>
                                        <option value="unconfirmed">Unconfirmed</option>
                                        <option value="final">Final Payment</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3">
                                <div class="w-1/2 flex-grow" wire:ignore>
                                    <label for="event_id" class="mr-2">Event:</label>
                                    <select id="event_id" wire:model="eventId" class="form-select rounded w-full">
                                        <option value="">Select Event</option>
                                        @foreach ($events as $event)
                                            <option value="{{ $event->id }}">{{ $event->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="w-1/2 flex-grow ml-4" wire:ignore>
                                    <label for="user_id" class="mr-2">User:</label>
                                    <select id="user_id" wire:model="userId" class="form-select rounded w-full">
                                        <option value="">Select User</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <!-- Filter Row -->
                            <div class="flex items-center p-3">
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
                            <div class="mt-4 mb-4">
                                {{ $unconfirmedPayments->links() }}
                            </div>
                            <div class="border rounded-lg scrollmenu">
                                <table class="table w-full uppercase">
                                    <thead>
                                        <tr>
                                            <th class="wrap-text"><a wire:click="sortBy('created_at')"
                                                    href="#">Date Created</a>
                                            </th>
                                            <th class="wrap-text">Event</th>
                                            <th>Sales Order Number</th>
                                            <th>DP Amount</th>
                                            <th>Remaining Bill</th>
                                            <th class="wrap-text">Customer Name</th>
                                            <th class="wrap-text">Phone Number</th>
                                            {{-- <th>Account Number</th> --}}
                                            <th>Created By</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($unconfirmedPayments as $payment)
                                            <tr>
                                                <td class="wrap-text">{{ $payment->created_at->format('d M y') }}</td>
                                                <td class="wrap-text">
                                                    {{ strtoupper($payment->salesOrder->event->name) }}</td>
                                                <td>
                                                    <a href="{{ route('sales-orders.create', ['event_id' => $payment->salesOrder->event->id, 'order_id' => $payment->salesOrder->id]) }}"
                                                        class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                        {{ $payment->salesOrder->sales_order_number }}
                                                        <a href="{{ route('sales-orders.payment', ['sales_order_id' => $payment->salesOrder->id, 'event_id' => $payment->salesOrder->event_id]) }}"
                                                            class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                            <i class="fas fa-money-bill"
                                                                title="{{ $payment->salesOrder->is_paid ? 'Payment History' : 'Pay' }}"></i>
                                                        </a>
                                                    </a>
                                                </td>
                                                <td class="whitespace-no-wrap text-right">Rp.
                                                    {{ number_format($payment->amount, 2, ',', '.') }}
                                                    @if($payment->deposit_amount > 0)
                                                        <br/>
                                                        Deposit used: Rp.
                                                        {{ number_format($payment->deposit_amount, 2, ',', '.') }}
                                                        @if($payment->amount - $payment->deposit_amount > 0)
                                                        <br/>
                                                        Customer paid: Rp.
                                                        {{ number_format($payment->amount - $payment->deposit_amount, 2, ',', '.') }}
                                                        @endif
                                                    @endif
                                                </td>
                                                <td class="whitespace-no-wrap text-right">Rp.
                                                    {{ number_format($payment->salesOrder->remainingBill(), 2, ',', '.') }}
                                                </td>
                                                <td class="wrap-text">
                                                    {{ strtoupper($payment->salesOrder->customer->name) }}</td>
                                                <td class="wrap-text text-center">
                                                    {{ substr($payment->salesOrder->customer->phone, -4) ?? 'N/A' }}
                                                </td>
                                                {{-- <td>{{ $payment->account_number }}</td> --}}
                                                <td>{{ $payment->user ? $payment->user->name : '' }} </td>
                                                <td>
                                                    @if (!$payment->salesOrder->is_paid && !$payment->salesOrder->is_confirmed_paid)
                                                        @if ($payment->is_confirmed)
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-green-500 text-white text-xxs mb-2">DP
                                                                Confirmed</span><br />
                                                        @else
                                                            <button
                                                                wire:click="$emit('openModal', 'confirm-payment-modal', {{ json_encode(['paymentId' => $payment->id]) }})"
                                                                class="btn btn-primary text-xxs">Confirm DP</button>
                                                        @endif
                                                    @endif
                                                    @if ($payment->salesOrder->is_canceled)
                                                        <div class="mt-2">
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-gray-800 text-white">Cancelled</span>
                                                            @if ($payment->salesOrder->isRefunded())
                                                                <span
                                                                    class="rounded-full px-2 py-1 bg-blue-500 text-white">Refunded</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    @if ($payment->salesOrder->is_paid && !$payment->salesOrder->is_confirmed_paid)
                                                        <button
                                                            wire:click="$emit('openModal', 'confirm-final-payment-modal', {{ json_encode(['salesOrderId' => $payment->salesOrder->id]) }})"
                                                            class="btn btn-primary text-xxs mt-2">Confirm Final
                                                            Payment</button>
                                                    @endif
                                                    @if ($payment->salesOrder->is_confirmed_paid)
                                                        <div class="mt-2">
                                                            <span
                                                                class="rounded-full px-2 py-1 bg-sky-600 text-white text-xxs">Final
                                                                Payment Confirmed
                                                            </span>
                                                        </div>
                                                    @endif
                                                    {{-- Request to disable : 19 Mar 2025
                                                        @if (!$payment->salesOrder->is_paid)
                                                        <button type="button"
                                                            wire:click="$emit('openModal', 'cancel-sales-order-modal', {{ json_encode([
                                                                'customerId' => $payment->salesOrder->customer_id,
                                                                'orderId' => $payment->salesOrder->id,
                                                                'isPaid' => $payment->salesOrder->isPaid,
                                                                'paidAmount' => $payment->salesOrder->totalPayments(),
                                                            ]) }})"
                                                            class="btn btn-danger text-xxs"><i
                                                                class="fa fa-times mr-2"></i>Cancel order</button>
                                                    @else
                                                        @can('isAdmin', Auth::user())
                                                            <button type="button"
                                                                wire:click="$emit('openModal', 'cancel-sales-order-modal', {{ json_encode([
                                                                    'customerId' => $payment->salesOrder->customer_id,
                                                                    'orderId' => $payment->salesOrder->id,
                                                                    'isPaid' => $payment->salesOrder->isPaid,
                                                                    'paidAmount' => $payment->salesOrder->totalPayments(),
                                                                ]) }})"
                                                                class="btn btn-danger text-xxs"><i
                                                                    class="fa fa-times mr-2"></i>Cancel order</button>
                                                        @endcan
                                                    @endif --}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                {{ $unconfirmedPayments->links() }} <!-- Display pagination links -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Set focus on the search input field when the page loads
        document.getElementById("searchInput").focus();
    });
    document.addEventListener('livewire:load', function() {
        Livewire.on('paymentConfirmed', () => {
            console.log("Payment Confirmed");
            toastr.success('Payment is successfully marked as paid.');
            window.livewire.emit(
                'refreshData'); // Assuming refreshData is a method in your Livewire component
        });
    });

    document.addEventListener('rollrock:ready', function() {
        $('#event_id').select2().on('change', function() {
            @this.set('eventId', $(this).val());
        });
        $('#user_id').select2().on('change', function() {
            @this.set('userId', $(this).val());
        });
    });
</script>
