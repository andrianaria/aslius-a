<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Events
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
                            <div class="flex items-center justify-between p-3 mt-8">
                                <div class="flex-grow">
                                    <!-- Search input -->
                                    <input id="searchInput" wire:model="search" type="text"
                                        class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                        placeholder="Find Event..." />
                                </div>
                                <div class="ml-4">
                                    <!-- Add Sales Order button -->
                                    <a href="{{ route('events.create') }}" class="btn btn-primary">Create
                                        Event</a>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-4">
                                <div class="flex justify-between w-full">
                                    <div class="w-1/2 mr-2">
                                        <label for="startDate" class="mr-2 text-gray-700">Start Date:</label>
                                        <input type="date" id="startDate" wire:model="startDate"
                                            class="form-input w-full focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    </div>

                                    <div class="w-1/2 mr-2">
                                        <label for="endDate" class="mr-2 text-gray-700">End Date:</label>
                                        <input type="date" id="endDate" wire:model="endDate"
                                            class="form-input w-full focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 mb-4">

                                <div class="ml-2 w-full flex-grow">
                                    <label for="showInactive" class="inline-flex items-center">
                                        <input id="showInactive" wire:model="showInactive" type="checkbox"
                                            class="form-checkbox text-blue-500">
                                        <span class="ml-2 text-gray-700">Show Inactive Events</span>
                                    </label>
                                </div>

                            </div>

                            @if ($events && $events->isEmpty())
                                <p class="p-4 text-center">No data available.
                                </p>
                            @else
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-xs w-full">
                                        <thead>
                                            <tr>
                                                <th class=""></th>
                                                <th class="whitespace-no-wrap w-40"><a wire:click="sortBy('name')"
                                                        href="#">Event</a></th>
                                                <th class=""><a wire:click="sortBy('barcode')"
                                                        href="#">Date</a></th>
                                                <th class="whitespace-no-wrap w-16"><a wire:click="sortBy('barcode')"
                                                        href="#">Order shipped</a></th>
                                                <th class="whitespace-no-wrap w-16"><a wire:click="sortBy('barcode')"
                                                        href="#">Order paid but not shipped</a></th>
                                                <th class="whitespace-no-wrap w-16"><a wire:click="sortBy('barcode')"
                                                        href="#">Order cancelled</a></th>
                                                <th class="whitespace-no-wrap"><a wire:click="sortBy('barcode')"
                                                        href="#">Action</a></th>
                                                <th class="w-1/10 text-xxs">Active?</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($events as $event)
                                                <tr>
                                                    <td class="whitespace-no-wrap">
                                                        {{ ($events->currentPage() - 1) * $events->perPage() + $loop->iteration }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">
                                                        <a href="{{ route('sales-orders', ['event_id' => $event->id]) }}"
                                                            class="text-blue-600 hover:text-blue-800 cursor-pointer uppercase">
                                                            {{ $event->name }}
                                                        </a>
                                                    </td>
                                                    <td class="whitespace-no-wrap">{{ $event->date }}</td>
                                                    <td class="whitespace-no-wrap text-right">
                                                        {{ $event->shipped_orders_count }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right">
                                                        {{ $event->paid_not_shipped_orders_count }}</td>
                                                    <td class="whitespace-no-wrap text-right">
                                                        {{ $event->canceled_orders_count }}
                                                    </td>
                                                    <td class="whitespace-no-wrap text-center">
                                                        <a href="{{ route('events.create', ['event_id' => $event->id]) }}"
                                                            class="btn btn-secondary">
                                                            <i class="fas fa-edit" title="Edit"></i> Edit
                                                        </a>
                                                        <a href="{{ route('sales-orders.create', ['event_id' => $event->id]) }}"
                                                            class="btn btn-secondary ml-2">Create Sales Order</a>
                                                    </td>
                                                    <td class="whitespace-no-wrap text-right text-xxs">
                                                        <div
                                                            class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                                                            <input {{ $event->is_active ? 'checked' : '' }}
                                                                type="checkbox" name="toggle" id="toggle"
                                                                class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"
                                                                wire:change="toggleActive({{ $event->id }})" />
                                                            <label for="toggle"
                                                                class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    {{ $events->links() }} <!-- Display pagination links -->
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
