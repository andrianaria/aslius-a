<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Brand List') }}
    </h2>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-6">
                            <x-notification></x-notification>

                            @if ($brands->isEmpty() && $search == '')
                                <p class="p-4 text-center">No data available. <a href="{{ route('brands.create') }}"
                                        class="text-blue-600 hover:text-blue-800">Create new brand</a></p>
                            @else
                                <div class="flex items-center justify-between p-3 mb-4">
                                    <div class="flex-grow">
                                        <!-- Search input -->
                                        <input id="searchInput" wire:model="search" type="text"
                                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                            placeholder="Search Brand..." />
                                    </div>

                                    <div class="ml-4">
                                        <!-- Add Brand button -->
                                        <a href="{{ route('brands.create') }}" class="btn btn-primary">
                                            Add Brand
                                        </a>
                                    </div>
                                </div>
                                <div class="mt-4 mb-4">
                                    {{ $brands->links() }}
                                </div>

                                <div class="border rounded-lg scrollmenu">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="w-1/3">
                                                    <a wire:click="sortBy('name')" href="#">Brand Name</a>
                                                </th>
                                                <th class="w-1/3">
                                                    <a wire:click="sortBy('slug')" href="#">Slug</a>
                                                </th>
                                                <th class="w-1/3">
                                                    Description</th>
                                                <th class="w-1/3">
                                                    Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($brands as $brand)
                                                <tr>
                                                    <td class="whitespace-no-wrap uppercase">{{ $brand->name }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">{{ $brand->slug }}
                                                    </td>
                                                    <td class="whitespace-no-wrap uppercase">{{ $brand->remarks }}
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('brands.create', ['brandId' => $brand->id]) }}"
                                                            class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                            <i class="fas fa-edit"></i> <!-- Font Awesome edit icon -->
                                                        </a>
                                                        <a class="text-red-600 hover:text-red-800 ml-2 cursor-pointer"
                                                            wire:click.prevent="$emit('confirmDelete', {{ $brand->id }},
                                                            {text: 'The brand will be permanently deleted!',
                                                            confirmButtonText: 'Delete!',}, 'deleteBrand')">
                                                            <i class="fas fa-trash-alt"></i>
                                                            <!-- Font Awesome delete icon -->
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    {{ $brands->links() }} <!-- Display pagination links -->
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<x-confirmation></x-confirmation>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Set focus on the search input field when the page loads
        document.getElementById("searchInput").focus();
    });
</script>
