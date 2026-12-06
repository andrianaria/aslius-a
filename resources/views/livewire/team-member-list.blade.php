<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('User List') }}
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

                            @if ($users->isEmpty() && $search == '')
                                <p class="p-4 text-center">No data available. <a href="{{ route('users.create') }}"
                                        class="text-blue-600 hover:text-blue-800">Create a new user</a></p>
                            @else
                                <div class="flex items-center justify-between p-3 mb-4">
                                    <div class="flex-grow">
                                        <!-- Search input -->
                                        <input id="searchInput" wire:model="search" type="text"
                                            class="form-input focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                                            placeholder="Search User..." />
                                    </div>

                                    <div class="ml-4">
                                        <!-- Add Users button -->
                                        <a href="{{ route('users.create') }}" class="btn btn-primary">
                                            Add User
                                        </a>
                                    </div>
                                </div>
                                <div class="mt-4 mb-4">
                                    {{ $users->links() }}
                                </div>
                                <div class="border rounded-lg scrollmenu">
                                    <table class="table text-sm w-full">
                                        <thead>
                                            <tr>
                                                <th class="w-1/5">
                                                    <a wire:click="sortBy('name')" href="#">Name</a>
                                                </th>
                                                <th class="w-1/5">
                                                    <a wire:click="sortBy('username')" href="#">Username</a>
                                                </th>
                                                <th class="w-1/5">
                                                    <a wire:click="sortBy('email')" href="#">Email</a>
                                                </th>
                                                <th class="w-1/5">
                                                    <a wire:click="sortBy('phone_number')" href="#">Phone
                                                        Number</a>
                                                </th>
                                                <th class="w-1/5">
                                                    <a wire:click="sortBy('role_id')" href="#">Role</a>
                                                </th>
                                                <th class="w-1/5">
                                                    <a wire:click="sortBy('isMasterAdmin')" href="#">Is Master
                                                        Admin</a>
                                                </th>
                                                <th class="w-1/5">
                                                    Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($users as $user)
                                                <tr>
                                                    <td class="whitespace-no-wrap uppercase">{{ $user->name }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">{{ $user->username }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">{{ $user->email }}
                                                    </td>
                                                    <td class="whitespace-no-wrap">{{ $user->phone_number }}
                                                    </td>
                                                    <td class="whitespace-no-wrap uppercase">{{ $user->role->name }}
                                                    </td>
                                                    <td class="whitespace-no-wrap uppercase">
                                                        {{ $user->isMasterAdmin ? 'YES' : 'NO' }}
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('users.create', ['userId' => $user->id]) }}"
                                                            class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                                            <i class="fas fa-edit"></i> <!-- Font Awesome edit icon -->
                                                        </a>
                                                        <!--<a class="text-red-600 hover:text-red-800 ml-2 cursor-pointer"
                                                            wire:click.prevent="$emit('confirmDelete', {{ $user->id }},
                                                            {text: 'The user will be permanently deleted!',
                                                            confirmButtonText: 'Delete!',}, 'deleteUser')">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </a>-->
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    {{ $users->links() }} <!-- Display pagination links -->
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
