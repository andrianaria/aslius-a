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

<body class="font-sans antialiased">
    <div class="flex justify-center items-center p-4">
        <!-- Container div with padding -->
        <div class="mx-4 my-2 border border-black p-4 text-sm">
            <table class="table-fixed w-full p-4">
                <tr>
                    <td> <x-authentication-card-logo /></td>
                    <td class="text-right font-extrabold text-xl mr-4">{{ $packingLabelNumber }}</td>
                </tr>
            </table>
            <hr />
            <ul>
                <table class="table w-full mb-3">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">UPC</th>
                            <th class="px-4 py-2">Box</th>
                            <th class="px-4 py-2">Category</th>
                            <th class="px-4 py-2">Brand</th>
                            <th class="px-4 py-2">Description</th>
                            <th class="px-4 py-2">Size</th>
                            <th class="px-4 py-2">Color</th>
                            <th class="px-4 py-2">Quantity</th>
                            <th class="px-4 py-2">Price</th>
                            <th class="px-4 py-2">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td class="border px-4 py-2">
                                    {{ $item['upc'] }}
                                </td>
                                <td class="border px-4 py-2 text-center">
                                    {{ $item['box'] }}
                                </td>
                                <td class="border px-4 py-2 uppercase">
                                    {{ $item['category'] }}
                                </td>
                                <td class="border px-4 py-2 uppercase">
                                    {{ $item['brand'] }}</td>
                                <td class="border px-4 py-2 uppercase">
                                    {{ $item['name'] }}
                                </td>
                                <td class="border px-4 py-2 uppercase">
                                    {{ $item['size'] }}
                                </td>
                                <td class="border px-4 py-2 uppercase">
                                    {{ $item['color'] }}
                                </td>
                                <td class="border px-4 py-2 text-right">
                                    {{ $item['quantity'] }}
                                </td>
                                <td class="border px-4 py-2 text-right">
                                    $
                                    {{ number_format($item['purchase_price'], 2, ',', '.') }}
                                </td>
                                <td class="border px-4 py-2 text-right">
                                    $ {{ number_format($item['quantity'] * $item['purchase_price'], 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7" class="border px-4 py-2 text-right"><strong>Grand Total:</strong></td>
                            <td class="border px-4 py-2 text-right"><strong>{{ $grandTotalQuantity }}</strong></td>
                            <td></td>
                            <td class="border px-4 py-2 text-right"><strong> $
                                    {{ number_format($grandTotalPurchasePrice, 2, ',', '.') }}</strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </ul>
        </div>
    </div>
</body>

</html>
