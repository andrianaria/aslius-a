<x-guest-layout>
    <main class="min-h-screen flex items-center justify-center p-8">
        <section class="text-center">
            <x-application-logo />
            <h1 class="text-2xl font-bold mt-6">Roll&amp;Rock</h1>
            <p class="mt-4">Orders, inventory, payments, and warehouse operations.</p>
            <a class="btn-primary mt-6" href="{{ route('login') }}">Sign in</a>
        </section>
    </main>
</x-guest-layout>
