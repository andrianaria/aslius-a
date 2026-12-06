<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-2">
                Set Lost / Damaged / Expired / Entry Mistake Stock
            </h2>
            <div class="p-2">
                <div class="mb-4">
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="mt-4">
                        <label for="warehouseId" class="block font-medium text-sm text-gray-700">Warehouse:</label>
                        <select id="warehouseId" wire:model="warehouseId" class="form-select rounded w-full">
                            <option value="1">US Stock</option>
                            <option value="2">JKT Stock</option>
                        </select>
                        <p class="mt-1 text-xs text-gray-500">
                            Available stock: {{ number_format($this->getAvailableStock(), 2, ',', '.') }}
                        </p>
                        @error('warehouseId')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mt-4">
                        <label for="quantity" class="block font-medium text-sm text-gray-700">Quantity:</label>
                        <input type="number" wire:model="quantity" class="form-control rounded w-full" />
                        @error('quantity')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mt-4">
                        <label for="status" class="block font-medium text-sm text-gray-700">Set stock as:</label>
                        <select id="status" wire:model="status" class="form-select rounded w-full">
                            <option value="lost">Lost</option>
                            <option value="broken">Damaged</option>
                            <option value="expired">Expired</option>
                            <option value="entry_mistake">Entry Mistake</option>
                        </select>
                    </div>
                </div>
                <div name="footer mt-4 text-right!">
                    <button wire:click="closeModal" class="btn-secondary">
                        Back
                    </button>

                    <button wire:click="updateStockStatus" class="ml-2 btn-danger">
                        Change Stock Status
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
