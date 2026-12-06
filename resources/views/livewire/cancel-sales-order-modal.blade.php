<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-2">
                Cancel Order
            </h2>
            <div class="p-2">
                <div class="mb-4">
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    <p>Are you sure you want to cancel this order?</p>

                    <div class="mt-4">
                        <label for="reason" class="block font-medium text-sm text-gray-700">Reason for
                            cancellation:</label>
                        <input type="text" wire:model="reason" id="reason"
                            class="mt-1 block w-full focus:ring-blue-500 focus:border-blue-500 shadow-sm sm:text-sm border-gray-300 rounded-md" />
                    </div>

                    @if ($paidAmount > 0)
                        <div class="mt-4">
                            <label for="refundAmount" class="block font-medium text-sm text-gray-700">Refund to
                                customer:</label>
                            <input type="text" wire:model="refundAmount" id="refundAmount"
                                class="mt-1 block w-full focus:ring-blue-500 focus:border-blue-500 shadow-sm sm:text-sm border-gray-300 rounded-md" />
                        </div>

                        <div class="mt-4">
                            <label class="block font-medium text-sm text-gray-700">Upload proof of payment
                                (optional):</label>
                            <input type="file" wire:model="proofOfPayment" />
                        </div>
                    @endif
                    <div class="mt-4 p-4 border border-yellow-400 bg-yellow-100 rounded-md flex items-center gap-2">
                        <input wire:model="refundToDeposit" type="checkbox" id="refundToDeposit" class="form-checkbox h-5 w-5 text-yellow-500">
                        <label for="refundToDeposit" class="font-semibold text-yellow-800">
                            Apply this refund to <span class="underline">customer deposit</span> so the customer can use it later.
                        </label>
                    </div>

                </div>
                <div class="footer mt-4 text-right">
                    <button wire:click="closeModal" class="btn-secondary">
                        Back
                    </button>

                    <button wire:click="cancelOrder" class="ml-2 btn-danger">
                        Cancel Order
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
