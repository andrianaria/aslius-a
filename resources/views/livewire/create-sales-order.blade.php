<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $isEditing ? ($order->is_paid ? 'Sales Order (' . $order->sales_order_number . ')' : 'Edit Sales Order (' . $order->sales_order_number . ')') : 'Create Sales Order' }}
    </h2>
</x-slot>
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg text-xs">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-6">
                            @if (session('success'))
                                <div class="mb-4">
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                    <button class="btn btn-primary">Create Sales Order</button>
                                </div>
                            @endif
                            <x-notification></x-notification>
                            <x-confirmation></x-confirmation>
                            @if ($isEditing && !$order->is_canceled)
                                <div class="mb-4 text-right text-xs">
                                    <textarea id="paymentReminderMessage" style="opacity:0;position:absolute;z-index:-1;">{{ $copyMessage }}</textarea>

                                    @if ($downPaymentConfirmed)
                                        <button class="btn btn-secondary" onclick="copyPaymentReminder()"><i
                                                class="fa fa-envelope mr-2"></i>Copy Payment
                                            Reminder</button>
                                    @endif
                                    <a href="{{ route('sales-orders.print-label', ['salesOrderId' => $order->id]) }}"
                                        class="btn btn-primary" target="_blank" rel="noopener noreferrer"><i
                                            class="fa fa-print mr-2"></i>Print Shipping Label</a>

                                    @can('isFinance', Auth::user())
                                        <button type="button"
                                            wire:click="$emit('openModal', 'cancel-sales-order-modal', {{ json_encode(['customerId' => $order->customer_id, 'orderId' => $order->id, 'isPaid' => $order->isPaid, 'paidAmount' => $sumPayments]) }})"
                                            class="btn btn-danger"><i class="fa fa-times mr-2"></i>Cancel order</button>
                                    @endcan
                                </div>
                            @endif
                            <div class="mb-4">
                                @if ($errors->any())
                                    <div class="alert alert-danger p-2 mb-2">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if (session()->has('message'))
                                    <div class="alert alert-success">{{ session('message') }}</div>
                                @endif
                                <div class="row mb-2">
                                    @if ($order->is_canceled)
                                        Status: <span
                                            class="rounded-full px-2 py-1 bg-gray-800 text-white">Cancelled</span>
                                        @if ($isRefunded)
                                            <span class="rounded-full px-2 py-1 bg-blue-500 text-white">Refunded</span>
                                        @endif
                                        <div class="row mt-2 mb-2 scrollmenu">
                                            <table class="table">
                                                <tr>
                                                    <th>Refund Date</th>
                                                    <th>Amount</th>
                                                    <th>Proof of Refund</th>
                                                    <th>Added By</th>
                                                    <th>Remarks</th>
                                                </tr>
                                                @foreach ($salesRefunds as $refund)
                                                    <tr>
                                                        <td>{{ $refund->created_at->format('d M Y') }}</td>
                                                        <td>Rp. {{ number_format($refund->amount, 2, ',', '.') }}</td>
                                                        <td>
                                                            @if ($refund->proof_of_refund_url)
                                                                <img wire:click="$emit('openModal', 'payment-proof-modal', {{ json_encode(['proofOfPaymentUrl' => $refund->proof_of_refund_url]) }})"
                                                                    src="{{ $refund->proof_of_refund_url }}"
                                                                    alt="Proof of Payment"
                                                                    class="cursor-pointer w-16 h-16">
                                                            @else
                                                                No Proof of Payment Uploaded.
                                                            @endif
                                                        </td>
                                                        <td>{{ $refund->created_by }}</td>
                                                        <td>{{ $refund->remarks }}</td>
                                                    </tr>
                                                @endforeach
                                            </table>
                                        </div>
                                    @else
                                        @if ($order->is_paid)
                                            Status: <span
                                                class="rounded-full px-2 py-1 bg-green-500 text-white">Paid</span>
                                        @else
                                            Status: <span
                                                class="rounded-full px-2 py-1 bg-red-500 text-white">Unpaid</span>
                                        @endif
                                    @endif
                                </div>
                                <form wire:submit.prevent="createOrder">
                                    <!-- Customer -->
                                    <div class="row mb-2">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="mb-3">
                                                <label for="customer_id"
                                                    class="block font-medium text-gray-700 mb-2">Customer</label>
                                                <div class="flex align-items-center" wire:ignore>
                                                    <select wire:model="customer_id" id="customer_id"
                                                        class="form-control w-3/4 focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text-xs border-gray-300 rounded-md uppercase"
                                                        wire:change="customerChanged"
                                                        {{ $order->is_paid || $order->is_canceled ? 'disabled' : '' }}>
                                                        <option value="">Select Customer</option>
                                                        @foreach ($customers as $customer)
                                                            <option value="{{ $customer->id }}">
                                                                {{ strtoupper($customer->name) }}
                                                                ({{ $customer->phone }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <a wire:click="$emit('openModal', 'customer-create-modal')"
                                                        class="btn btn-link">
                                                        <i class="fas fa-plus-circle ml-4 mt-2"></i>
                                                    </a>
                                                </div>
                                                <div>
                                                    @error('customer_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Event -->
                                            <div class="mb-3">
                                                <label for="event_id"
                                                    class="block font-medium text-gray-700 mb-2">Event</label>
                                                <div class="flex align-items-center" wire:ignore>
                                                    <select wire:model="event_id" id="event_id"
                                                        class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm border-gray-300 rounded-md"
                                                        {{ $order->is_paid || $order->is_canceled ? 'disabled' : '' }}>
                                                        <option value="">Select Event</option>
                                                        @foreach ($events as $event)
                                                            <option value="{{ $event->id }}">
                                                                {{ strtoupper($event->name) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('event_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <!-- Sales Type -->
                                            <div class="mb-3">
                                                <label for="sales_type_id"
                                                    class="block font-medium text-xs text-gray-700 mb-2">Order Type
                                                </label>
                                                <select wire:model="sales_type_id" id="sales_type_id"
                                                    class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm border-gray-300 rounded-md"
                                                    {{ $order->is_paid or ($order->is_canceled ? 'disabled' : '') }}>
                                                    <option value="">Select order type</option>
                                                    @foreach ($salesTypes as $type)
                                                        <option value="{{ $type->id }}">{{ $type->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('sales_type_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Address -->
                                            <div class="mb-3">
                                                <label for="address"
                                                    class="block font-medium text-xs mb-2">Address</label>
                                                @if (!$order->is_paid && !$order->is_canceled)
                                                    <textarea wire:model="address" id="address"
                                                        class="form-control uppercase focus:ring-blue-500 focus:border-blue-500
                                                        block w-full shadow-sm text-xs border-gray-300 rounded-md"
                                                        rows="3" placeholder="Enter address"></textarea>
                                                @else
                                                    {{ $order->address }}
                                                @endif
                                                @error('address')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Phone Number -->
                                            <div class="mb-3">
                                                <label for="phone_number"
                                                    class="block font-medium text-xs text-gray-700 mb-2">Phone number
                                                </label>
                                                @if (!$order->is_paid && !$order->is_canceled)
                                                    <input type="text" wire:model="phone_number" id="phone_number"
                                                        class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm
                                                        text-xs border-gray-300 rounded-md"
                                                        placeholder="Enter phone number">
                                                @else
                                                    {{ $order->phone_number }}
                                                @endif
                                                @error('phone_number')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="order_date"
                                                    class="block font-medium text-xs text-gray-700 mb-2">Order date
                                                </label>
                                                @if (!$order->is_paid && !$order->is_canceled)
                                                    <input id="order_date" type="date" wire:model="order_date"
                                                        class="form-input text-xs w-full  border-gray-300 rounded-md" />
                                                @else
                                                    {{ $order_date }}
                                                @endif
                                                @error('order_date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                                    <div>
                                        @error('product')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="mt-4">
                                        @if (!$order->is_paid && !$order->is_canceled)
                                            <!-- Search Product to Add Section -->
                                            <div class="mb-4">
                                                <label class="block font-medium text-xs text-gray-700 mb-2">Add
                                                    products</label>
                                                <div class="w-full">
                                                    <input type="text"
                                                        class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-xs border-gray-300 rounded-md"
                                                        placeholder="Search Products..."
                                                        wire:model.debounce.500ms="search" />
                                                    @can('isMasterAdmin', auth()->user())
                                                        <button type="button" class="mt-4 btn btn-primary"
                                                            wire:click="$emit('openModal', 'product-create-modal')">Create
                                                            new product</button>
                                                    @endcan
                                                </div>
                                                @if (!empty($search) && $products->count() > 0)
                                                    <div class="shadow rounded border mt-2 p-2">
                                                        <ul>
                                                            @foreach ($products as $product)
                                                                <li class="mb-1">
                                                                    <button wire:click="addItem({{ $product->id }})"
                                                                        type="button"
                                                                        class="btn btn-link p-0 m-0 align-baseline uppercase">{{ $product->upc }}
                                                                        - {{ $product->category->name }} -
                                                                        {{ $product->brand->name }}
                                                                        -
                                                                        {{ $product->name }}
                                                                        ({{ $product->color }} - {{ $product->size }})
                                                                    </button>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @elseif (!empty($search) && $products->count() == 0)
                                                    <div class="shadow rounded border mt-2 p-2"> No product found.
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                        {{-- <button wire:click="addItem" class="btn btn-primary">Add product</button> --}}
                                        <label
                                            class="mt-3 block font-medium text-xs text-gray-700 mb-2">Products</label>
                                        <div class="border rounded-lg scrollmenu">

                                            <table class="table w-full mb-3">
                                                <thead>
                                                    <tr>
                                                        <th class="px-4 py-2">UPC</th>
                                                        <th class="w-1/10">Picture</th>
                                                        <th class="px-4 py-2 wrap-text">Category</th>
                                                        <th class="px-4 py-2 wrap-text">Brand</th>
                                                        <th class="px-4 py-2 wrap-text">Description</th>
                                                        <th class="px-4 py-2 wrap-text">Color</th>
                                                        <th class="px-4 py-2 wrap-text">Size</th>
                                                        <th class="px-4 py-2">Quantity</th>
                                                        <th class="px-4 py-2">Price</th>
                                                        <th class="px-4 py-2">Total</th>
                                                        @if (!$order->is_paid && !$order->is_canceled)
                                                            <th class="px-4 py-2">Action</th>
                                                        @endif
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($items as $index => $item)
                                                        <tr>
                                                            <td class="border px-4 py-2">
                                                                {{ $item['upc'] }}
                                                            </td>
                                                            <td class="whitespace-no-wrap fixed-width-80">
                                                                @if ($item['picture_url'] && file_exists(public_path($item['picture_url'])))
                                                                    <img src="{{ $item['picture_url'] }}"
                                                                        alt="Product Picture" height="100px"
                                                                        height="auto">
                                                                @else
                                                                    <img src="/assets/default-thumbnail.svg"
                                                                        alt="Default Thumbnail" width="60px"
                                                                        height="auto">
                                                                @endif
                                                            </td>
                                                            <td class="border px-4 py-2 uppercase wrap-text">
                                                                {{ $item['category'] }} </td>
                                                            <td class="border px-4 py-2 uppercase wrap-text">
                                                                {{ $item['brand'] }} </td>
                                                            <td class="border px-4 py-2 uppercase wrap-text">
                                                                {{ $item['name'] }} <br />
                                                                @if ($item['is_fulfilled'])
                                                                    <span
                                                                        class="rounded-full px-2 py-1 bg-green-500 text-white">Fulfilled</span>
                                                                @endif
                                                                @if ($item['is_canceled'])
                                                                    <div
                                                                        class="flex items-center text-xxs text-white bg-yellow-500 px-2 py-1 rounded-full mt-1 w-fit">
                                                                        <i class="fas fa-info-circle mr-1"></i>
                                                                        Canceled – {{ $item['reason'] }}
                                                                    </div>
                                                                @endif
                                                            </td>
                                                            <td class="border px-4 py-2 uppercase wrap-text">
                                                                {{ $item['color'] }} </td>
                                                            <td class="border px-4 py-2 uppercase wrap-text">
                                                                {{ $item['size'] }} </td>
                                                            <td class="border px-4 py-2 text-right">
                                                                @if (!$order->is_paid && !$order->is_canceled)
                                                                    @can('isMasterAdmin', auth()->user())
                                                                        <input type="number"
                                                                            wire:model="items.{{ $index }}.quantity"
                                                                            class="form-control fixed-width-80"
                                                                            min="1" />
                                                                    @else
                                                                        {{ $item['quantity'] }}
                                                                    @endcan
                                                                @else
                                                                    {{ $item['quantity'] }}
                                                                @endif
                                                            </td>
                                                            <td class="border px-4 py-2 text-right">
                                                                @if (!$order->is_paid && !$order->is_canceled)
                                                                    @can('isMasterAdmin', auth()->user())
                                                                        <input type="number"
                                                                            wire:model="items.{{ $index }}.price"
                                                                            class="form-control" min="1" />
                                                                    @else
                                                                        Rp.
                                                                        {{ number_format($item['price'], 2, ',', '.') }}
                                                                    @endcan
                                                                @else
                                                                    Rp.
                                                                    {{ number_format($item['price'], 2, ',', '.') }}
                                                                @endif
                                                            </td>
                                                            <td class="border px-4 py-2 text-right">
                                                                Rp.
                                                                {{ number_format(floatval($item['price']) * intval($item['quantity']), 2, ',', '.') }}
                                                            </td>
                                                            @if (!$order->is_paid && !$order->is_canceled)
                                                                <td class="border px-4 py-2">
                                                                    @if (!$item['is_canceled'])
                                                                        <button type="button" title="Cancel Item"
                                                                            wire:click="$emit('openModal', 'cancel-sales-order-item-modal', {{ json_encode(['itemId' => $item['id'], 'orderId' => $order->id, 'productName' => $item['name'] . ' ' . $item['color'] . ' ' . $item['size']]) }})"
                                                                            class="btn btn-warning">
                                                                            <i class="fas fa-ban mr-1"></i>
                                                                        </button>
                                                                    @endif
                                                                    @if (!$isEditing)
                                                                        <button type="button" title="Delete Item"
                                                                            wire:click="removeItem({{ $index }})"
                                                                            class="btn btn-danger
                                                                            "><i
                                                                                class="fas fa-trash"></i></button>
                                                                    @endif
                                                                </td>
                                                            @endif
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Shipping price -->
                                        <div class="mb-3 mt-4 text-right">
                                            <label for="shipping_price"
                                                class="block font-medium text-xs text-gray-700 mb-2">Shipping fee
                                                (optional)
                                            </label>
                                            @if (!$order->is_paid && !$order->is_canceled)
                                                <input type="text" wire:model.lazy="shipping_price"
                                                    id="shipping_price"
                                                    class="form-control w-full focus:ring-blue-500 focus:border-blue-500 block text-right shadow-sm sm:text-xs border-gray-300 rounded-md"
                                                    placeholder="Enter shipping fee">
                                            @else
                                                Rp. {{ number_format($order->shipping_price, 2, ',', '.') }}</span>
                                            @endif
                                            @error('shipping_price')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <!-- Insurance -->
                                        <div class="mb-3 mt-4 text-right">
                                            <label for="insurance"
                                                class="block font-medium text-xs text-gray-700 mb-2">Insurance
                                                (optional)
                                            </label>
                                            @if (!$order->is_paid && !$order->is_canceled)
                                                <input type="text" wire:model="insurance" id="insurance"
                                                    class="form-control w-full focus:ring-blue-500 focus:border-blue-500 block text-right shadow-sm sm:text-xs border-gray-300 rounded-md"
                                                    placeholder="Enter insurance">
                                            @else
                                                Rp. {{ number_format($order->insurance, 2, ',', '.') }}</span>
                                            @endif
                                            @error('insurance')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <!-- Total Amount Section -->
                                        <div class="mt-3 mb-3 text-right">
                                            <span class="block font-semibold mb-2">Total order: Rp.
                                                {{ number_format($totalAmount, 2, ',', '.') }}</span>
                                        </div>
                                        @if (!$order->is_paid && $order->id)
                                            <div class="mt-3 mb-3 text-right">
                                                <span class="block font-semibold mb-2">Already paid: Rp.
                                                    {{ number_format($sumPayments, 2, ',', '.') }}</span>
                                            </div>
                                            <div class="mt-3 mb-3 text-right">
                                                <span class="block font-semibold mb-2">Remaining balance: Rp.
                                                    {{ number_format($remainingAmount, 2, ',', '.') }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <hr />

                                    @if(!$downPaymentConfirmed)
                                        <div class="mb-2">
                                            <label class="block font-medium text-xs text-gray-700 mb-2">
                                                Customer Deposit Balance:
                                                <span class="text-green-600">
                                                    Rp. {{ number_format($customerDepositBalance, 0, ',', '.') }}
                                                </span>
                                            </label>
                                        </div>

                                        <div class="mb-2">
                                            <input type="checkbox" id="useDeposit" wire:model="useDeposit"
                                                class="form-checkbox h-4 w-4 text-green-500">
                                            <label for="useDeposit" class="text-xs text-gray-700 ml-2">
                                                Use Customer Deposit for Down Payment
                                            </label>
                                        </div>

                                        @if ($useDeposit)
                                            <div class="mt-2 text-xs rounded-md p-2 border bg-yellow-50 border-yellow-400 text-yellow-800">
                                                @if ($downPaymentAmount > $customerDepositBalance)
                                                    Customer deposit will cover <strong>Rp. {{ number_format($customerDepositBalance, 0, ',', '.') }}</strong>.<br>
                                                    Customer needs to transfer an additional <strong>Rp. {{ number_format($downPaymentAmount - $customerDepositBalance, 0, ',', '.') }}</strong> to complete the down payment.
                                                @else
                                                    Down payment of <strong>Rp. {{ number_format($downPaymentAmount, 0, ',', '.') }}</strong> will be fully paid from deposit.
                                                @endif
                                            </div>
                                        @endif
                                    @endif

                                    <div class="row mb-2 mt-2">

                                        <div class="mb-2">
                                            @if ($downPaymentConfirmed)
                                                <span class="rounded-full px-2 py-1 bg-green-500 text-white">DP
                                                    Confirmed</span>
                                            @endif
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="mb-3">
                                                <label for="down_payment"
                                                    class="block font-medium text-xs text-gray-700 mb-2">
                                                    Down Payment Amount
                                                </label>
                                                <div>
                                                    <div class="flex items-center space-x-2">
                                                        <input type="number" id="downPaymentAmount"
                                                            wire:model="downPaymentAmount"  {{ ($downPaymentConfirmed && Auth::user()->can('notFinance')) ? 'disabled' : '' }}
                                                            class="form-control focus:ring-blue-500 focus:border-blue-500 w-full shadow-sm sm:text-xs border-gray-300 rounded-md">
                                                        @if(!$downPaymentConfirmed)
                                                            <button type="button" wire:click="payAll"
                                                            class="btn btn-primary whitespace-nowrap">Pay All</button>
                                                        @endif
                                                    </div>
                                                        @if ($downPaymentAmount > $totalAmount)
                                                            <span class="text-warning mt-2">Warning: Down payment exceeds
                                                                total amount.</span>
                                                        @endif
                                                        @error('downPaymentAmount')
                                                            <span class="text-danger mt-2">{{ $message }}</span>
                                                        @enderror
                                                        @if ($depositAmount > 0)
                                                            <div class="mt-2 text-xs rounded-md p-2 border bg-yellow-50 border-yellow-400 text-yellow-800">
                                                                Deposit used for down payment: <strong>Rp. {{ number_format($depositAmount, 0, ',', '.') }}</strong>.<br>
                                                            </div>
                                                        @endif
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="grid grid-cols-2 gap-4">
                                            <div class="mb-3">
                                                <label for="down_payment"
                                                    class="block font-medium text-xs text-gray-700 mb-2">Proof of
                                                    Payment</label>
                                                <div class="flex align-items-center" wire:ignore>
                                                    @if ($proofOfPaymentUrl)
                                                        <img wire:click="$emit('openModal', 'payment-proof-modal', {{ json_encode(['proofOfPaymentUrl' => $proofOfPaymentUrl]) }})"
                                                            src="{{ $proofOfPaymentUrl }}" alt="Proof of Payment"
                                                            class="cursor-pointer w-16 h-16">
                                                    @endif
                                                    <input type="file" id="proofOfPayment"
                                                        wire:model="proofOfPayment"
                                                        class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-xs border-gray-300 rounded-md">

                                                </div>
                                            </div>
                                        </div> --}}
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="mb-3">
                                                <label for="down_payment"
                                                    class="block font-medium text-xs text-gray-700 mb-2">Account
                                                    Name</label>
                                                <div class="flex align-items-center" wire:ignore>
                                                    <input type="text" id="accountName" wire:model="accountName" {{ ($downPaymentConfirmed && Auth::user()->can('notFinance')) ? 'disabled' : '' }}
                                                        class="form-control uppercase focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-xs border-gray-300 rounded-md">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="mb-3">
                                                <label for="down_payment"
                                                    class="block font-medium text-xs text-gray-700 mb-2">Account
                                                    Number</label>
                                                <div class="flex align-items-center" wire:ignore>
                                                    <input type="text" id="accountNumber"
                                                        wire:model="accountNumber" {{ ($downPaymentConfirmed && Auth::user()->can('notFinance')) ? 'disabled' : '' }}
                                                        class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-xs border-gray-300 rounded-md">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="mb-3">
                                                <label for="payment_date"
                                                    class="block font-medium text-xs text-gray-700 mb-2">Payment
                                                    Date</label>
                                                <div class="flex align-items-center">
                                                    <input type="date" id="payment_date" wire:model="payment_date" {{ ($downPaymentConfirmed && Auth::user()->can('notFinance')) ? 'disabled' : '' }}
                                                        class="form-control focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-xs border-gray-300 rounded-md">
                                                    @error('payment_date')
                                                        <span class="text-danger mt-2">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="mb-3">
                                                <label for="remarks"
                                                    class="block font-medium text-xs text-gray-700 mb-2">Remarks</label>
                                                <div class="flex align-items-center">
                                                    <input type="text" id="remarks" wire:model="remarks" {{ ($downPaymentConfirmed && Auth::user()->can('notFinance')) ? 'disabled' : '' }}
                                                        class="form-control uppercase focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-xs border-gray-300 rounded-md">
                                                    @error('remarks')
                                                        <span class="text-danger mt-2">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <hr />
                            @if ($order->is_canceled)
                                {{-- refund table and proof --}}
                            @endif
                            @if (!$order->is_paid && !$order->is_canceled)
                                <div class="mt-3 mb-3">
                                    <label class="block font-medium text-xs text-gray-700 mb-2">Installments</label>
                                    <div class="flex items-center">
                                        <input id="is_installment" type="checkbox" wire:model="is_installment"
                                            class="form-checkbox h-5 w-5 text-blue-600">
                                        <span class="ml-2 text-gray-700">Mark if the customer pays in
                                            installments</span>
                                    </div>
                                </div>

                                <!-- Installment Amount -->
                                <div class="mb-3" @if (!$is_installment) style="display: none;" @endif>
                                    <label class="block font-medium text-xs text-gray-700 mb-2">Tenor
                                    </label>
                                    <input type="number" wire:model="installment"
                                        class="form-control w-1/2 focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text-xs border-gray-300 rounded-md"
                                        min=0 max=12>
                                </div>

                                <!-- Due Date -->
                                <div class="mb-3" @if (!$is_installment) style="display: none;" @endif>
                                    <label class="block font-medium text-xs text-gray-700 mb-2">Due
                                        Date</label>
                                    <input type="date" wire:model="due_date"
                                        class="form-control w-1/2 focus:ring-blue-500 focus:border-blue-500 block shadow-sm sm:text-xs border-gray-300 rounded-md">
                                </div>
                            @endif

                            <div class="text-right mt-4">
                                <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
                                @if (!$order->is_paid && !$order->is_canceled)
                                    <button type="submit"
                                        class="btn btn-primary">{{ isset($order->id) ? 'Update' : 'Create' }}
                                        Sales Order</button>
                                @endif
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

<script>
    document.addEventListener('rollrock:ready', function() {
        $('#customer_id').select2();
        $('#customer_id').on('change', function() {
            @this.set('customer_id', $(this).val()); // Update the Livewire property
            @this.call('customerChanged'); // Trigger the Livewire method
        });
        $('#event_id').select2();
        $('#event_id').on('change', function() {
            @this.set('event_id', $(this).val()); // Update the Livewire property
        });

    });

    document.addEventListener('livewire:load', function() {
        Livewire.on('customerCreated', newCustomer => {
            toastr.success('Customer ' + newCustomer.name + ' is successfully created.');
            Livewire.emit('refreshCustomer',
                newCustomer); // Trigger a Livewire event to refresh the data
        });
        Livewire.on('productCreated', function() {
            toastr.success('Product is successfully created.');
            // Livewire.emit('refreshProduct'); // Trigger a Livewire event to refresh the data
        });
        Livewire.on('refreshSelect2', newCustomer => {
            let newOption = new Option(newCustomer.name + " (" + newCustomer.phone + ")", newCustomer
                .id,
                true, true);
            @this.set('customer_id', newCustomer.id);
            $('#customer_id').append(newOption).trigger('change');
        });
        Livewire.on('cancelOrder', function() {
            toastr.success('Order is canceled.');
            Livewire.emit('cancelOrderStatus'); // Trigger a Livewire event to refresh the data
        });
        Livewire.on('cancelItem', function() {
            toastr.success('Item is canceled.');
            Livewire.emit('cancelItemStatus'); // Trigger a Livewire event to refresh the data
        });
        Livewire.on('depositConfirmed', function() {
            Livewire.emit('addDeposit'); // Trigger a Livewire event to refresh the data
        });
    });

    function copyPaymentReminder() {
        // Select the textarea containing the message
        var copyText = document.getElementById("paymentReminderMessage");
        copyText.style.opacity = 1; // Make it visible to ensure copying works properly
        copyText.select(); // Select the text
        document.execCommand("copy"); // Execute the copy command
        copyText.style.opacity = 0; // Make it invisible again
        // Optionally, display a notification to the user
        toastr.success('Payment reminder copied to clipboard.');
    }
</script>
