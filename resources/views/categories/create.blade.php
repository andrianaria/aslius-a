<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Category') }}
        </h2>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @livewire('category-create')
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body p-6">
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form wire:submit.prevent="store">
                                    @csrf

                                    <div class="mb-2">
                                        <label class="block font-semibold mb-2" for="name">Name</label>
                                        <input wire:model="name" type="text" id="name" name="name"
                                            class="form-input" required oninput="generateSlug()">
                                    </div>

                                    <div class="mb-2">
                                        <label class="block font-semibold mb-2" for="slug">Slug</label>
                                        <input wire:model="slug" type="text" id="slug" name="slug"
                                            class="form-input" required>
                                    </div>

                                    <div class="mb-2">
                                        <label class="block font-semibold mb-2" for="remarks">Remarks</label>
                                        <textarea wire:model="remarks" id="remarks" name="remarks" class="form-input"></textarea>
                                    </div>

                                    <button type="submit"
                                        class="bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">
                                        Add Category
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function generateSlug() {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        // Convert name to lowercase and replace spaces with dashes
        const slug = nameInput.value.toLowerCase().replace(/ /g, '-');

        // Set the slug input value
        slugInput.value = slug;
    }
</script>
