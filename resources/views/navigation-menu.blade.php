<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-mark class="block h-9 w-auto" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    @if (Auth::check())
                        @can('isAdmin', Auth::user())
                            <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                        @endcan

                        @can('notWarehouse', Auth::user())
                            <x-nav-link href="{{ route('events') }}" :active="request()->routeIs('event')">
                                {{ __('Events') }}
                            </x-nav-link>

                            <!-- Add Order dropdown -->
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="nav-slot">
                                        {{ __('Sales Orders') }}
                                        <i class="pl-2 text-xs fas fa-chevron-right"></i>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <!-- Order List -->
                                    <x-dropdown-link href="{{ route('sales-orders') }}">
                                        {{ __('Order list') }}
                                    </x-dropdown-link>
                                    <!-- Create Order -->
                                    <x-dropdown-link href="{{ route('sales-orders.create') }}">
                                        {{ __('Create New Order') }}
                                    </x-dropdown-link>
                                    @can('financeAccess', Auth::user())
                                        <x-dropdown-link href="{{ route('confirm-down-payment') }}">
                                            {{ __('Confirm Payment') }}
                                        </x-dropdown-link>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        @endcan
                    @endif

                    <!-- Add US Receiving dropdown -->
                    @can('staffAccess', Auth::user())
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="nav-slot">
                                    {{ __('US Receiving') }}
                                    <i class="pl-2 text-xs fas fa-chevron-right"></i>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <!-- US Receiving List -->
                                <x-dropdown-link href="{{ route('purchase-orders') }}">
                                    {{ __('US Receiving List') }}
                                </x-dropdown-link>
                                <!-- Create US Receiving -->
                                <x-dropdown-link href="{{ route('purchase-orders.create') }}">
                                    {{ __('Create US Receiving') }}
                                </x-dropdown-link>
                                <x-dropdown-link href="{{ route('packing-labels') }}">
                                    {{ __('Packing List') }}
                                </x-dropdown-link>
                                <x-dropdown-link href="{{ route('packing-labels.create') }}">
                                    {{ __('Create Packing List') }}
                                </x-dropdown-link>
                                <!-- <x-dropdown-link href="{{ route('master.suppliers') }}">
                                                                                                                                                {{ __('Suppliers') }}
                                                                                                                                            </x-dropdown-link> -->
                                {{-- <x-dropdown-link href="{{ route('cogs-input') }}">
                                    {{ __('Input COGS') }}
                                </x-dropdown-link> --}}
                            </x-slot>
                        </x-dropdown>
                    @endcan

                    @can('warehouseAccess', Auth::user())
                        <!-- Add JKT Receiving dropdown -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="pt-6 text-xs font-medium leading-5
                            text-gray-500 transition duration-150 ease-in-out
                            hover:text-gray-700 focus:outline-none transition">
                                    {{ __('JKT Receiving') }}
                                    <i class="pl-2 text-xs fas fa-chevron-right"></i>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <!-- Buat Order -->
                                <x-dropdown-link href="{{ route('jkt-receivings') }}">
                                    {{ __('Process JKT Receiving') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    @endcan
                    @can('notFinance', Auth::user())
                        <!-- Add Stock dropdown -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="nav-slot">
                                    {{ __('Stock') }}
                                    <i class="pl-2 text-xs fas fa-chevron-right"></i>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                @can('notFinance', Auth::user())
                                    <x-dropdown-link href="{{ route('pulling-stocks') }}">
                                        {{ __('Pulling Stock') }}
                                    </x-dropdown-link>
                                @endcan
                                <x-dropdown-link href="{{ route('stocks') }}">
                                    {{ __('Stock List') }}
                                </x-dropdown-link>
                                <x-dropdown-link href="{{ route('stock-logs') }}">
                                    {{ __('Stock Movement') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    @endcan

                    @if (Auth::check())
                        @can('notWarehouse', Auth::user())
                            <!-- Add Report dropdown-->
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="nav-slot">
                                        {{ __('Report') }}
                                        <i class="pl-2 text-xs fas fa-chevron-right"></i>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link href="{{ route('outstanding-report') }}">
                                        {{ __('Outstanding Report') }}
                                    </x-dropdown-link>
                                    @can('financeAccess', Auth::user())
                                        @can('isAdmin', Auth::user())
                                            <x-dropdown-link href="{{ route('item-sales-report') }}">
                                                {{ __('Sales Report') }}
                                            </x-dropdown-link>
                                            <x-dropdown-link href="{{ route('sales-report') }}">
                                                {{ __('Sales Report (New)') }}
                                            </x-dropdown-link>
                                        @endcan
                                        <x-dropdown-link href="{{ route('payment-refund-report') }}">
                                            {{ __('Payment & Refund Report') }}
                                        </x-dropdown-link>
                                    @endcan
                                    <x-dropdown-link href="{{ route('deposit-transactions-report') }}">
                                        {{ __('Deposit Transactions Report') }}
                                    </x-dropdown-link>
                                    @can('isAdmin', Auth::user())
                                        <x-dropdown-link href="{{ route('item-fulfilment-report') }}">
                                            {{ __('Item Fulfillment Report') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('us-stock-report') }}">
                                            {{ __('US Stock Report') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('packing-list-cogs-report') }}">
                                            {{ __('Packing List with COGS Report') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link href="{{ route('profit-loss-report') }}">
                                            {{ __('Profit Loss Report') }}
                                        </x-dropdown-link>
                                    @endcan
                                </x-slot>
                            </x-dropdown>
                        @endcan

                        @can('developerAccess', Auth::user())
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="nav-slot">
                                        {{ __('Dev') }}
                                        <i class="pl-2 text-xs fas fa-chevron-right"></i>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link href="{{ route('dev.sales-orders') }}">
                                        {{ __('Sales Order') }}
                                    </x-dropdown-link>
                                </x-slot>
                            </x-dropdown>
                        @endcan


                        <!-- Add Master dropdown -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="nav-slot">
                                    {{ __('Master Data') }} <i class="pl-2 text-xs fas fa-chevron-right"></i>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <!-- Master Item -->
                                @can('notFinance', Auth::user())
                                    <x-dropdown-link href="{{ route('master.item') }}">
                                        {{ __('Items') }}
                                    </x-dropdown-link>
                                @endcan
                                @can('notWarehouse', Auth::user())
                                    <!-- Master Customer -->
                                    <x-dropdown-link href="{{ route('master.customer') }}">
                                        {{ __('Customers') }}
                                    </x-dropdown-link>
                                @endcan
                                @can('notFinance', Auth::user())
                                    <!-- Master Category -->
                                    <x-dropdown-link href="{{ route('master.category') }}">
                                        {{ __('Categories') }}
                                    </x-dropdown-link>
                                    <!-- Master Brand -->
                                    <x-dropdown-link href="{{ route('master.brand') }}">
                                        {{ __('Brand') }}
                                    </x-dropdown-link>
                                @endcan
                            </x-slot>
                        </x-dropdown>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <!-- Teams Dropdown -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="ml-3 relative">
                        <x-dropdown align="right" width="60">
                            <x-slot name="trigger">
                                <span class="inline-flex rounded-md">
                                    <button type="button"
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-xs leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                        {{ Auth::user()->currentTeam->name }}

                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    </button>
                                </span>
                            </x-slot>

                            <x-slot name="content">
                                <div class="w-60">
                                    <!-- Team Management -->
                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        {{ __('Manage Team') }}
                                    </div>

                                    <!-- Team Settings -->
                                    <x-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}">
                                        {{ __('Team Settings') }}
                                    </x-dropdown-link>

                                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                        <x-dropdown-link href="{{ route('teams.create') }}">
                                            {{ __('Create New Team') }}
                                        </x-dropdown-link>
                                    @endcan

                                    <!-- Team Switcher -->
                                    @if (Auth::user()->allTeams()->count() > 1)
                                        <div class="border-t border-gray-200"></div>

                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            {{ __('Switch Teams') }}
                                        </div>

                                        @foreach (Auth::user()->allTeams() as $team)
                                            <x-switchable-team :team="$team" />
                                        @endforeach
                                    @endif
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @endif

                <!-- Settings Dropdown -->
                <div class="ml-3 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button
                                    class="flex text-xs border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                    <img class="h-8 w-8 rounded-full object-cover"
                                        src="{{ Auth::user()->profile_photo_url }}"
                                        alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button"
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-xs leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                        {{ Auth::user()->name }}

                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <!-- Account Management -->
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage Account') }}
                            </div>

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            @if (Auth::check())
                                @can('isAdmin', Auth::user())
                                    <x-dropdown-link href="{{ route('master.user') }}">
                                        {{ __('Manage team account') }}
                                    </x-dropdown-link>
                                @endcan
                            @endif

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-dropdown-link>
                            @endif

                            <div class="border-t border-gray-200"></div>
                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf

                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @if (Auth::check())
                @can('isAdmin', Auth::user())
                    <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                @endcan
        </div>

        @can('notWarehouse', Auth::user())
            <x-responsive-nav-link href="{{ route('events') }}" :active="request()->routeIs('event')">
                {{ __('Events') }}
            </x-responsive-nav-link>

            <!-- Add Order dropdown -->
            <x-responsive-dropdown align="left" width="48">
                <x-slot name="trigger">
                    <button class="nav-responsive-slot">
                        {{ __('Sales Orders') }}
                        <i class="pl-2 text-xs fas fa-chevron-right"></i>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <!-- Order List -->
                    <x-dropdown-link href="{{ route('sales-orders') }}">
                        {{ __('Order list') }}
                    </x-dropdown-link>
                    <!-- Create Order -->
                    <x-dropdown-link href="{{ route('sales-orders.create') }}">
                        {{ __('Create New Order') }}
                    </x-dropdown-link>
                    @can('financeAccess', Auth::user())
                        <x-dropdown-link href="{{ route('confirm-down-payment') }}">
                            {{ __('Confirm Payment') }}
                        </x-dropdown-link>
                    @endcan
                </x-slot>
            </x-responsive-dropdown>
        @endcan
        @endif

        <!-- Add US Receiving dropdown -->
        @can('staffAccess', Auth::user())
            <x-responsive-dropdown align="left" width="48">
                <x-slot name="trigger">
                    <button class="nav-responsive-slot">
                        {{ __('US Receiving') }}
                        <i class="pl-2 text-xs fas fa-chevron-right"></i>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <!-- US Receiving List -->
                    <x-dropdown-link href="{{ route('purchase-orders') }}">
                        {{ __('US Receiving List') }}
                    </x-dropdown-link>
                    <!-- Create US Receiving -->
                    <x-dropdown-link href="{{ route('purchase-orders.create') }}">
                        {{ __('Create US Receiving') }}
                    </x-dropdown-link>
                    <x-dropdown-link href="{{ route('packing-labels') }}">
                        {{ __('Packing List') }}
                    </x-dropdown-link>
                    <x-dropdown-link href="{{ route('packing-labels.create') }}">
                        {{ __('Create Packing List') }}
                    </x-dropdown-link>
                    <x-dropdown-link href="{{ route('master.suppliers') }}">
                        {{ __('Suppliers') }}
                    </x-dropdown-link>
                </x-slot>
            </x-responsive-dropdown>
        @endcan

        @can('warehouseAccess', Auth::user())
            <!-- Add JKT Receiving dropdown -->
            <x-responsive-dropdown align="left" width="48">
                <x-slot name="trigger">
                    <button class="nav-responsive-slot">
                        {{ __('JKT Receiving') }}
                        <i class="pl-2 text-xs fas fa-chevron-right"></i>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <!-- Buat Order -->
                    <x-dropdown-link href="{{ route('jkt-receivings') }}">
                        {{ __('Process JKT Receiving') }}
                    </x-dropdown-link>
                </x-slot>
            </x-responsive-dropdown>
        @endcan
        @can('notFinance', Auth::user())
            <!-- Add Stock dropdown -->
            <x-responsive-dropdown align="left" width="48">
                <x-slot name="trigger">
                    <button class="nav-responsive-slot">
                        {{ __('Stock') }}
                        <i class="pl-2 text-xs fas fa-chevron-right"></i>
                    </button>
                </x-slot>

                <x-slot name="content">
                    @can('warehouseAccess', Auth::user())
                        <x-dropdown-link href="{{ route('pulling-stocks') }}">
                            {{ __('Pulling Stock') }}
                        </x-dropdown-link>
                    @endcan
                    <x-dropdown-link href="{{ route('stocks') }}">
                        {{ __('Stock List') }}
                    </x-dropdown-link>
                    <x-dropdown-link href="{{ route('stock-logs') }}">
                        {{ __('Stock Movement') }}
                    </x-dropdown-link>
                </x-slot>
            </x-responsive-dropdown>
        @endcan

        @if (Auth::check())
            @can('notWarehouse', Auth::user())
                <!-- Add Report dropdown-->
                <x-responsive-dropdown align="left" width="48">
                    <x-slot name="trigger">
                        <button class="nav-responsive-slot">
                            {{ __('Report') }}
                            <i class="pl-2 text-xs fas fa-chevron-right"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link href="{{ route('outstanding-report') }}">
                            {{ __('Outstanding Report') }}
                        </x-dropdown-link>
                        @can('financeAccess', Auth::user())
                            <x-dropdown-link href="{{ route('item-sales-report') }}">
                                {{ __('Sales Report') }}
                            </x-dropdown-link>
                            <x-dropdown-link href="{{ route('sales-report') }}">
                                {{ __('Sales Report (New)') }}
                            </x-dropdown-link>
                            <x-dropdown-link href="{{ route('payment-refund-report') }}">
                                {{ __('Payment & Refund Report') }}
                            </x-dropdown-link>
                        @endcan
                        <x-dropdown-link href="{{ route('deposit-transactions-report') }}">
                            {{ __('Deposit Transactions Report') }}
                        </x-dropdown-link>
                        @can('isAdmin', Auth::user())
                            <x-dropdown-link href="{{ route('item-fulfilment-report') }}">
                                {{ __('Item Fulfillment Report') }}
                            </x-dropdown-link>
                            <x-dropdown-link href="{{ route('us-stock-report') }}">
                                {{ __('US Stock Report') }}
                            </x-dropdown-link>
                            <x-dropdown-link href="{{ route('packing-list-cogs-report') }}">
                                {{ __('Packing List with COGS Report') }}
                            </x-dropdown-link>
                            <x-dropdown-link href="{{ route('profit-loss-report') }}">
                                {{ __('Profit Loss Report') }}
                            </x-dropdown-link>
                        @endcan
                    </x-slot>
                </x-responsive-dropdown>
            @endcan

            @can('developerAccess', Auth::user())
                <x-responsive-dropdown align="left" width="48">
                    <x-slot name="trigger">
                        <button class="nav-responsive-slot">
                            {{ __('Dev') }}
                            <i class="pl-2 text-xs fas fa-chevron-right"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link href="{{ route('dev.sales-orders') }}">
                            {{ __('Sales Order') }}
                        </x-dropdown-link>
                    </x-slot>
                </x-responsive-dropdown>
            @endcan


            <!-- Add Master dropdown -->
            <x-responsive-dropdown align="left" width="48">
                <x-slot name="trigger">
                    <button class="nav-responsive-slot">
                        {{ __('Master Data') }} <i class="pl-2 text-xs fas fa-chevron-right"></i>
                    </button>
                </x-slot>
                <x-slot name="content">
                    @can('notFinance', Auth::user())
                        <!-- Master Item -->
                        <x-dropdown-link href="{{ route('master.item') }}">
                            {{ __('Items') }}
                        </x-dropdown-link>
                    @endcan
                    @can('notWarehouse', Auth::user())
                        <!-- Master Customer -->
                        <x-dropdown-link href="{{ route('master.customer') }}">
                            {{ __('Customers') }}
                        </x-dropdown-link>
                    @endcan
                    @can('notFinance', Auth::user())
                        <!-- Master Category -->
                        <x-dropdown-link href="{{ route('master.category') }}">
                            {{ __('Categories') }}
                        </x-dropdown-link>
                        <!-- Master Brand -->
                        <x-dropdown-link href="{{ route('master.brand') }}">
                            {{ __('Brand') }}
                        </x-dropdown-link>
                    @endcan
                </x-slot>
            </x-responsive-dropdown>

        @endif

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="flex items-center px-4">
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                    <div class="shrink-0 mr-3">
                        <img class="h-10 w-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}"
                            alt="{{ Auth::user()->name }}" />
                    </div>
                @endif

                <div>
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-xs text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <!-- Account Management -->
                <x-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                    <x-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                        {{ __('API Tokens') }}
                    </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf

                    <x-responsive-nav-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>

                <!-- Team Management -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="border-t border-gray-200"></div>

                    <div class="block px-4 py-2 text-xs text-gray-400">
                        {{ __('Manage Team') }}
                    </div>

                    <!-- Team Settings -->
                    <x-responsive-nav-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}"
                        :active="request()->routeIs('teams.show')">
                        {{ __('Team Settings') }}
                    </x-responsive-nav-link>

                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                        <x-responsive-nav-link href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')">
                            {{ __('Create New Team') }}
                        </x-responsive-nav-link>
                    @endcan
                    <!-- Team Switcher -->
                    @if (Auth::user()->allTeams()->count() > 1)
                        <div class="border-t border-gray-200"></div>

                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ __('Switch Teams') }}
                        </div>

                        @foreach (Auth::user()->allTeams() as $team)
                            <x-switchable-team :team="$team" component="responsive-nav-link" />
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
    </div>
</nav>
