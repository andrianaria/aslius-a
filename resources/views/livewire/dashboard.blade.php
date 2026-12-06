<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Welcome') }}
    </h2>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <x-welcome />
            @can('isAdmin', Auth::user())
                {{-- <div class="bg-gray-200 bg-opacity-25 grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 p-6 lg:p-8">
                <div class="flex items-center w-full">
                    <!-- Start Date Filter -->
                    <div class="items-center">
                        <label for="start_date" class="mr-2">Start date:</label>
                        <input id="start_date" type="date" wire:model="startDate"
                            class="form-input w-full rounded-md" />
                    </div>

                    <!-- End Date Filter -->
                    <div class="items-center ml-4">
                        <label for="end_date" class="mr-2">End date:</label>
                        <input id="end_date" type="date" wire:model="endDate" class="form-input rounded w-full" />
                    </div>
                </div>

            </div>
            <div
                class="bg-gray-200 bg-opacity-25 grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 p-6 lg:p-8 text-center">
                <div class="border p-4">
                    <h2 class="text-lg text-bold">Sales Revenue</h2>
                    <br />
                    <span>Rp. {{ number_format($revenue, 2, ',', '.') }}</span>
                </div>
                <div class="border p-4">
                    <h2 class="text-lg text-bold">Sales Refund</h2>
                    <br />
                    <span>Rp. {{ number_format($salesRefund, 2, ',', '.') }}</span>
                </div>
                <div class="border p-4">
                    <h2 class="text-lg text-bold">Total Receivables</h2>
                    <br />
                    <span>Rp. {{ number_format($totalReceivables, 2, ',', '.') }}</span>
                </div>
                <div class="border p-4">
                    <h2 class="text-lg text-bold">Inventory Value (US)</h2>
                    <br />
                    <span>Rp. {{ number_format($inventoryValueUS, 2, ',', '.') }}</span>
                    <hr class="mt-2 mb-2" />
                    <h2 class="text-lg text-bold">Inventory Value (JKT)</h2>
                    <br />
                    <span>Rp. {{ number_format($inventoryValueJKT, 2, ',', '.') }}</span>
                </div>
            </div> --}}
            @endcan
        </div>

    </div>
</div>
