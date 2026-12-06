<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $isEditing ? 'Update Event' : 'Create Event' }}
    </h2>
</x-slot>
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-6">
                            <div class="py-6">
                                <!-- Your form code for creating an event -->
                                <form wire:submit.prevent="createEvent">
                                    <div class="mb-2">
                                        <label class="block font-medium text-sm text-gray-700 mb-2">Event</label>
                                        <input
                                            class="uppercase form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                            type="text" wire:model="name">
                                    </div>
                                    <div class="mb-2">
                                        <label class="block font-medium text-sm text-gray-700 mb-2">Date</label>
                                        <input
                                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                            type="date" wire:model="date">
                                    </div>
                                    <div class="text-right">
                                        <a href="{{ route('events') }}" class="btn btn-secondary mr-2">Back</a>
                                        <button type="submit" class="btn btn-primary">
                                            {{ $isEditing ? 'Update' : 'Create' }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
