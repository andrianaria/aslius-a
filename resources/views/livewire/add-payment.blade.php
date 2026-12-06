<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Add Payment/Refund
    </h2>
</x-slot>
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-6">
                            <div>
                                <!-- Remaining Amount -->
                                <div class="form-group mb-2">
                                    <label class="block font-medium text-sm text-gray-700 mb-2">Remaining
                                        payment</label>
                                    <span class="text-sm text-blue-600">Rp.
                                        {{ number_format($remainingAmount, 2, ',', '.') }}</span>
                                </div>

                                <div class="form-group mb-2">
                                    <label class="block font-medium text-sm text-gray-700 mb-2">Total Deposit
                                        </label>
                                    <span class="text-sm text-blue-600">Rp.
                                        {{ number_format($depositBalance, 2, ',', '.') }}</span>
                                </div>


                                <!-- Sales Order Number -->
                                <div class="form-group mb-2">
                                    <label class="block font-medium text-sm text-gray-700 mb-2">Sales Order
                                        Number</label>
                                    <span class="text-sm text-blue-600">{{ $salesOrderNumber }}</span>

                                </div>

                                <!-- Customer Name -->
                                <div class="form-group mb-2">
                                    <label class="block font-medium text-sm text-gray-700 mb-2">Customer
                                        Name</label>
                                    <span class="text-sm text-blue-600">{{ $customerName }}</span>
                                </div>
                            </div>
                            <hr />
                            @if (!$salesOrder->is_paid)
                                <div class="mt-4 mb-4">
                                    @if ($errors->any())
                                        <div class="alert alert-danger p-2 mb-2">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    @if (session()->has('message'))
                                        <div class="alert alert-success">{{ session('message') }}</div>
                                    @endif

                                    <div class="mb-6">
                                        <div
                                            class="inline-flex rounded-md shadow-sm border border-gray-300 overflow-hidden">
                                            <button type="button" wire:click="$set('activeTab', 'payment')"
                                                class="px-6 py-2 text-sm font-semibold focus:outline-none transition-all
                                                    {{ $activeTab === 'payment' ? 'bg-blue-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                                                Payment
                                            </button>

                                            <button type="button" wire:click="$set('activeTab', 'refund')"
                                                class="px-6 py-2 text-sm font-semibold focus:outline-none transition-all
                                                    {{ $activeTab === 'refund' ? 'bg-red-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                                                Refund
                                            </button>
                                        </div>
                                    </div>
                                    @if ($activeTab === 'payment')
                                        <form wire:submit.prevent="savePayment">
                                            @csrf

                                            <!-- Proof of Payment Upload -->
                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="mb-2">
                                                    <label for="proofOfPayment"
                                                        class="block font-medium text-sm text-gray-700 mb-2">Proof of
                                                        Payment</label>
                                                    <input wire:model="proofOfPayment" type="file"
                                                        name="proofOfPayment"
                                                        class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                </div>

                                                <!-- Payment Amount -->
                                                <div class="form-group">
                                                    <label for="amount"
                                                        class="block font-medium text-sm text-gray-700 mb-2">Payment
                                                        Amount</label>
                                                    <div class="flex items-center">
                                                        <input wire:model="amount" type="number" name="amount"
                                                            step="0.01"
                                                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text-sm border-gray-300 rounded-md"
                                                            required> <button type="button" wire:click="payAll"
                                                            class="ml-2 btn btn-primary">Pay All</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Payment Date -->
                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="mb-2">
                                                    <label for="paymentType"
                                                        class="block text-sm font-medium text-gray-700 mb-2">
                                                        Payment Method
                                                    </label>
                                                    <select wire:model="paymentType" id="paymentType" name="paymentType"
                                                        class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                        <option value="">Select payment type</option>
                                                        @foreach ($payments as $payment)
                                                            <option value="{{ $payment->id }}">{{ $payment->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="paymentDate"
                                                        class="block font-medium text-sm text-gray-700 mb-2">Payment
                                                        Date</label>
                                                    <input wire:model="paymentDate" type="date" name="paymentDate"
                                                        required
                                                        class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-1/2 shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                </div>
                                            </div>

                                            <!-- Remarks -->
                                            <div class="grid grid-cols-1 gap-4">
                                                <div class="mb-2">
                                                    <label for="remarks"
                                                        class="block font-medium text-sm text-gray-700 mb-2">Remarks
                                                    </label>
                                                    <div class="flex items-center">
                                                        <input wire:model="remarks" type="string" name="remarks"
                                                            class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text-sm border-gray-300 rounded-md w-full">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-2 mt-2 p-4 border border-yellow-400 bg-yellow-100 rounded-md flex items-center gap-2">
                                                <input wire:model="paymentFromDeposit" type="checkbox" id="paymentFromDeposit" class="form-checkbox h-5 w-5 text-yellow-500">
                                                <label for="paymentFromDeposit" class="font-semibold text-yellow-800">
                                                    Apply <span class="underline">customer deposit</span> for this payment.
                                                </label>
                                            </div>

                                            <div class="text-right">
                                                <a href="{{ route('sales-orders') }}"
                                                    class="btn btn-secondary mr-2">Back</a>
                                                <button type="submit" class="btn-primary"
                                                    wire:loading.attr="disabled">Add
                                                    Payment</button>
                                            </div>
                                        </form>
                                    @endif
                                    @if ($activeTab === 'refund')
                                        <form wire:submit.prevent="saveRefund">
                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="mb-2">
                                                    <label for="proofOfPayment"
                                                        class="block font-medium text-sm text-gray-700 mb-2">Proof of
                                                        Payment</label>
                                                    <input wire:model="proofOfPayment" type="file"
                                                        name="proofOfPayment"
                                                        class="form-input mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                </div>
                                                <div class="form-group">
                                                    <label for="refundAmount"
                                                        class="block text-sm font-medium text-gray-700 mb-2">Refund
                                                        Amount</label>
                                                    <input wire:model="amount" type="number"
                                                        class="form-input block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="mb-2">
                                                    <label for="refundDate"
                                                        class="block text-sm font-medium text-gray-700 mb-2">Refund
                                                        Date</label>
                                                    <input wire:model="paymentDate" type="date"
                                                        class="form-input block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                                                </div>

                                                <div class="form-group mt-2">
                                                    <label for="refundRemarks"
                                                        class="block text-sm font-medium text-gray-700 mb-2">Remarks</label>
                                                    <input wire:model="remarks" type="text"
                                                        class="form-input block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                                                </div>
                                            </div>

                                            <div class="mt-4 p-4 border border-yellow-400 bg-yellow-100 rounded-md flex items-center gap-2">
                                                <input wire:model="refundToDeposit" type="checkbox" id="refundToDeposit" class="form-checkbox h-5 w-5 text-yellow-500">
                                                <label for="refundToDeposit" class="font-semibold text-yellow-800">
                                                    Apply this refund to <span class="underline">customer deposit</span> so the customer can use it later.
                                                </label>
                                            </div>

                                            <div class="mt-4 text-right">
                                                <button type="submit" class="btn btn-danger" wire:loading.attr="disabled">Submit Refund</button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            @endif

                            <hr />
                            <!-- Payment History Table -->
                            <h3 class="text-xl mt-6">Payment History</h3>
                            <table class="mt-4 table min-w-full border rounded-lg overflow-hidden">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2">Type</th>
                                        <th class="px-4 py-2">Proof of Payment</th>
                                        <th class="px-4 py-2">Payment Date</th>
                                        <th class="px-4 py-2">Payment Amount</th>
                                        <th class="px-4 py-2">Added By</th>
                                        <th class="px-4 py-2">Confirmed By</th>
                                        <th class="px-4 py-2">Remarks</th>
                                        @can('developerAccess', Auth::user())
                                            <th class="px-4 py-2">Actions</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($this->getPayments() as $payment)
                                        <tr>
                                            <td class="px-4 py-2">
                                                <div class="flex flex-col items-start gap-1">
                                                    <span
                                                        class="{{ $payment->type === 'refund' ? 'text-red-600' : 'text-green-600' }}">
                                                        {{ ucfirst($payment->type) }}
                                                    </span>
                                                    @if (!empty($payment->is_deposit) && $payment->is_deposit)
                                                        <span class="inline-block text-yellow-700 bg-yellow-100 px-2 py-1 rounded">
                                                            @if (ucfirst($payment->type) === 'Refund')
                                                                to Deposit
                                                            @elseif (ucfirst($payment->type) === 'Payment')
                                                                from Deposit
                                                            @endif
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-4 py-2">
                                                @if ($payment->proof_of_payment_url)
                                                    <img wire:click="$emit('openModal', 'payment-proof-modal', {{ json_encode(['proofOfPaymentUrl' => $payment->proof_of_payment_url]) }})"
                                                        src="{{ $payment->proof_of_payment_url }}"
                                                        alt="Proof of Payment" class="cursor-pointer w-16 h-16">
                                                @else
                                                    No Proof of Payment Uploaded
                                                @endif
                                            </td>
                                            <td class="px-4 py-2">
                                                {{ \Carbon\Carbon::parse($payment->date)->format('d M Y') }}</td>
                                            <td
                                                class="px-4 py-2 { $payment->type === 'refund' ? 'text-red-600' : 'text-green-600' }}">
                                                Rp.
                                                {{ number_format($payment->amount, 2, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-2">{{ $payment->created_by }}</td>
                                            <td class="px-4 py-2">{{ $payment->confirmed_by }}</td>
                                            <td class="px-4 py-2">{{ $payment->remarks }}</td>
                                            @can('developerAccess', Auth::user())
                                                <td class="px-4 py-2 text-center">
                                                    <button type="button"
                                                        class="text-red-600 hover:text-red-800 cursor-pointer"
                                                        onclick="if (!confirm('Delete this {{ $payment->type }} history row?')) { event.stopImmediatePropagation(); return false; }"
                                                        wire:click="deleteHistoryItem('{{ $payment->type }}', {{ $payment->id }})">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            @endcan
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
