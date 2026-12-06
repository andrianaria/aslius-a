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
    <x-banner />

    <div wire:loading class="fixed inset-0 flex items-center justify-center bg-gray-200 bg-opacity-75 z-50">
        <div class="loader ease-linear rounded-full border-8 border-t-8 border-gray-200 h-32 w-32"></div>
    </div>
    <div class="min-h-screen bg-gray-100">
        @livewire('navigation-menu')

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

    @stack('modals')

    @livewireScripts
    @livewire('livewire-ui-modal')
    <script>
        window.livewire.on('showToast', param => {
            toastr[param['type']](param['message']);
        });
        window.addEventListener('showToast', event => {
            toastr[event.detail.type](event.detail.message,
                event.detail.title ?? ''), toastr.options = {
                "closeButton": true,
                "progressBar": true,
            }
        });
        window.Alpine = {
            disableShortcuts: true
        };

        function formatNumber(input) {
            let value = input.value.replace(/\./g, '').replace(',', '.'); // Remove existing formatting
            let formattedValue = parseFloat(value).toLocaleString('de-DE', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).replace('.', ',').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');

            input.value = formattedValue;
        }
    </script>
    <div class="flex items-center justify-center">
        <span class="text-center text-xxs">
            v1.3.0
        </span>
    </div>

</body>

</html>
