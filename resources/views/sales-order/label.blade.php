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
    <div class="border border-black p-4 text-sm" style="width:460px">
        <table class="table-fixed w-full text-center">
            <tr>
                <td class="text-center">
                    <img class="inline-block" src="/assets/rollrock-logo.png" alt="Roll&amp;Rock" width="220" height="40" style="object-fit:cover;object-position:center">
                    <br /><span class="text-lg">Orders and inventory</span>
                </td>
            </tr>
            <tr>
                <td class="text-xl font-bold uppercase"><i class="fas fa-phone"></i> {{ $admin['name'] }}
                    {{ $admin['phone_number'] }}</td>
            </tr>
        </table>


        {{-- <div class="text-2xl font-bold mt-4 mb-2">Customer Information</div> --}}
        <hr />
        <table class="table-fixed text-2xl font-extrabold align-top mt-2">
            {{-- <tr>
                <td class="font-bold">SO Number</td>
                <td class="font-bold p-2"> : </td>
                <td>{{ $salesOrderNumber }}</td>
            </tr> --}}
            <tr class="align-top">
                <td class="font-bold">Name</td>
                <td class="font-bold pl-2"> : </td>
                <td class="pl-2">{{ strtoupper($customerName) }}</td>
            </tr>
            <tr class="align-top">
                <td class="font-bold">HP</td>
                <td class="font-bold pl-2"> : </td>
                <td class="pl-2">{{ $customerPhoneNumber }}</td>
            </tr>
            <tr class="align-top">
                <td class="font-bold">Address</td>
                <td class="font-bold pl-2"> : </td>
                <td class="pl-2">{{ strtoupper($customerAddress) }}</td>
            </tr>
            <tr class="align-top">
                <td class="font-bold align-top">Note</td>
                <td class="font-bold pl-2"> : </td>
                <td class="pl-2">{{ strtoupper($categoriesString) }}</td>
            </tr>
        </table>
        {{-- <div class="text-lg font-bold mt-4 mb-2">Items:</div>
        <hr />
         <ul>
            @foreach ($itemsOrdered as $item)
                <li>
                    {{ $item['name'] }} [{{ $item['color'] }} {{ $item['size'] }}] <span
                        class="quantity">{{ $item['quantity'] }} pcs</span>
                </li>
            @endforeach
        </ul> --}}
        <table class="table-fixed p-2 border mt-4 text-md">
            <tr>
                <td class="p-4 text-center">
                    <p class="text-center font-bold text-md">PENTING !</p>
                    <p>
                        HARAP VIDEOKAN SEBELUM MEMBUKA
                        PAKET, JIKA TIDAK ADA VIDEO UNBOXING, KAMI TIDAK
                        MENERIMA COMPLAIN.</p>
                </td>
            </tr>
            <tr>
                <td class="text-lg font-bold text-center">
                    Thank you for shopping with us
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
