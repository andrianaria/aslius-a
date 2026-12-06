<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-2">
                Confirm Deposit
            </h2>
            <div class="p-2">
                <div class="mb-4">
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="space-y-2 text-sm text-gray-700">
                        <p><h3>Are you sure you want to continue?</h3></p><br/>
                        <p><strong>Customer Name:</strong> {{ $customer->name }}</p>
                        <p><strong>Available Deposit:</strong> Rp. {{ number_format($depositBalance, 0, ',', '.') }}</p>
                        <p><strong>Required Down Payment:</strong> Rp. {{ number_format($totalAmount, 0, ',', '.') }}</p>
                        <div class="text-center mt-2 rounded-md p-2 border bg-yellow-50 border-yellow-400">
                            <p class="text-yellow-600">⚠️ The customer needs to pay the remaining <strong>Rp. {{ number_format($remainingPayment, 0, ',', '.') }}</strong>.</p>
                            <p class="text-gray-500">📌 Please confirm that this additional amount has already been paid.</p>
                        </div>
                    </div>

                </div>
                <div class="footer mt-4 text-right">
                    <button wire:click="closeModal" class="btn-secondary">
                        Cancel
                    </button>

                    <button wire:click="confirmPayment" class="ml-2 btn-danger">
                        Confirm Deposit
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
