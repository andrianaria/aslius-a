<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Roll&Rock') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>

<body class="font-sans antialiased mt-8 ml-8">
    <div class="border border-black w-1/2 p-4 text-sm">
        @foreach ($pullingItems as $item)
            <table class="table-fixed w-full">
                <tr>
                    <td> <x-authentication-card-logo /></td>
                    <td class="text-right">Order Number: {{ $item->salesOrderNumber }}</td>
                    <td class="text-right">UPC : {{ $item->upc }}</td>
                    <td class="text-right">Product : {{ $item->productName }}</td>
                </tr>
            </table>


            <div class="text-lg font-bold mt-4 mb-2">Customer Information</div>
            <hr />
            <table class="table-fixed">
                <tr>
                    <td class="w-1/4 font-bold">Name:</td>
                    <td class="w-3/4">{{ $item->customerName }}</td>
                </tr>
                <tr>
                    <td class="w-1/4 font-bold">Phone Number:</td>
                    <td class="w-3/4">{{ $item->customerPhoneNumber }}</td>
                </tr>
                <tr>
                    <td class="w-1/4 font-bold">Address:</td>
                    <td class="w-3/4">{{ $item->customerAddress }}</td>
                </tr>
            </table>
    </div>
</body>

</html>
