<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-2">
                Cancel item {{ $productName }}
            </h2>
            <div class="p-2">
                <div class="mb-4">
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    <p>Are you sure you want to cancel this item?</p>

                    <div class="mt-4">
                        <label for="reason" class="block font-medium text-sm text-gray-700">Reason for
                            cancellation:</label>
                        <input type="text" wire:model="reason" id="reason"
                            class="mt-1 block w-full focus:ring-blue-500 focus:border-blue-500 shadow-sm sm:text-sm border-gray-300 rounded-md" />
                    </div>
                </div>
                <div class="footer mt-4 text-right">
                    <button wire:click="closeModal" class="btn-secondary">
                        Back
                    </button>

                    <button wire:click="cancelItem" class="ml-2 btn-danger">
                        Cancel Item
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
