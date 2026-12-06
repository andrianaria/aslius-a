<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Customer;
use App\Models\DepositTransaction;
use App\Models\Event;
use App\Models\MasterDeposit;
use App\Models\Payment;
use App\Models\Product;
use App\Models\PullingStock;
use App\Models\SalesOrderItemLog;
use App\Models\SalesOrderLog;
use App\Models\SalesType;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CreateSalesOrder extends Component
{
    // use WithFileUploads;

    public $customers;
    public $events;
    public $salesTypes;

    public $customer_id;
    public $event_id;
    public $sales_type_id = 1;
    public $status = 'new';
    public $address;
    public $phone_number;
    public $is_shipped = false;
    public $shipping_price = 0;
    public $insurance = 0;
    public $logistics;
    public $delivery_status;
    public $tracking_id;
    public $is_paid = false;
    public $is_canceled = false;
    public $isEditing = false;
    public $is_installment = false;
    public $installment = 0;
    public $due_date;
    public $order_id;
    public $order;
    public $isRefunded = false;
    public $order_date;

    public $displayDownPaymentAmount;
    public $downPaymentAmount;
    public $proofOfPayment;
    // public $proofOfPaymentUrl;
    public $accountName;
    public $accountNumber;
    public $downPaymentConfirmed;
    public $depositAmount;

    public $search = '';
    public $items = []; // Holds Sales Order Items.
    public $products; // Holds available products to be added.
    public $totalAmount = 0;
    public $sumPayments = 0;
    public $remainingAmount = 0;
    public $salesRefunds = [];
    public $payment_date;
    public $remarks;

    public $useDeposit = false;
    public $customerDepositBalance = 0;
    public $pageStatus = 'Create Sales Order';

    protected $listeners = ['refreshCustomer' => 'refreshCustomer', 'refreshProduct' => 'refreshProduct', 'cancelOrderStatus' => 'getData', 'cancelItemStatus' => 'cancelItem', 'addDeposit' => 'addDeposit'];

    public function mount($event_id = null, $order_id = null)
    {
        $this->event_id = $event_id;
        $this->order_id = $order_id;

        $this->getData();
    }

    public function getData()
    {
        $this->customers = Customer::all();
        $this->events = Event::where('is_active', true)->orderBy('date', 'desc')->get();
        $this->salesTypes = SalesType::all();
        $customer = Customer::find($this->customer_id);

        if ($this->order_id) {
            $this->order = SalesOrder::find($this->order_id);
            $this->customer_id = $this->order->customer_id;
            $this->event_id = $this->order->event_id;
            $this->sales_type_id = $this->order->sales_type_id;
            $this->address = $this->order->address;
            $this->phone_number = $this->order->phone_number;
            $this->is_installment = $this->order->is_installment;
            $this->installment = $this->order->installment;
            $this->due_date = $this->order->due_date;
            $this->order_date = $this->order->order_date ? \Carbon\Carbon::parse($this->order->order_date)->format('Y-m-d') : null; // Format the order date
            $this->shipping_price = $this->order->shipping_price ?? 0;
            $this->insurance = $this->order->insurance ?? 0;
            $this->populateItems($this->order->salesOrderItems);
            $this->totalAmount = $this->order->total_amount;
            $this->isEditing = true;
            $this->salesRefunds = $this->order->refunds;
            if (count($this->salesRefunds) > 0) {
                $this->isRefunded = $this->order->refunds[0]->is_refunded;
            }

            $customer = Customer::find($this->customer_id);
            $this->customerDepositBalance = $customer->getDepositBalance() ?? 0;

            // Calculate the sum of all previous payments for this Sales Order.
            $this->sumPayments = $this->order->totalPayments();
            $earliestPayment = Payment::where('sales_order_id', $this->order_id)
                ->where('is_dp', true)
                ->orderBy('payment_date', 'asc')
                ->first();
            if ($earliestPayment) {
                $this->downPaymentAmount = $earliestPayment->amount;
                // $this->proofOfPaymentUrl = $earliestPayment->proof_of_payment_url;
                $this->accountName = $earliestPayment->account_name;
                $this->accountNumber = $earliestPayment->account_number;
                $this->payment_date = $earliestPayment->payment_date->format('Y-m-d');
                $this->remarks = $earliestPayment->remarks;
                $this->downPaymentConfirmed = $earliestPayment->is_confirmed;
                $this->depositAmount = $earliestPayment->deposit_amount;
            }

            // Calculate the remaining amount.
            $this->remainingAmount = $this->order->remainingBill();
        } else {
            $this->order = new SalesOrder();
            if ($this->event_id) {
                $this->order->event_id = $this->event_id;
            }
        }
    }

    public function populateItems($items)
    {
        $this->items = [];
        foreach ($items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $this->items[] = [
                    'id' => $item->id,
                    'product_id' => $product->id,
                    'upc' => $product->upc,
                    'category' => $product->category->name,
                    'brand' => $product->brand->name,
                    'name' =>  $product->name,
                    'color' => $product->color,
                    'size' => $product->size,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'is_fulfilled' => $item->is_fulfilled,
                    'picture_url' => $product->picture_url,
                    'is_canceled' => $item->is_canceled,
                    'reason' => $item->cancel_reason,
                ];
                $this->search = ''; // Reset the search.
            }
        }
    }

    public function render()
    {
        $itemsList = '';
        $copyMessage = '';

        if ($this->order) {
            $customer_first_name = strtok($this->order?->customer?->name, " ");
        }

        if ($this->order->event && $this->order->customer) {
            $totalOrder = 0;
            foreach ($this->order->salesOrderItemsWithoutCanceled as $item) {
                $itemDetails = "{$item->product->brand->name} {$item->product->category->name} {$item->product->name} ({$item->product->color} - {$item->product->size}), Qty : " . $item->quantity . ",  Rp. " . number_format($item->total_amount, 2, ',', '.');
                $itemsList .= $itemDetails . "\n"; // Add a newline for each item for better readability
                $totalOrder += $item->total_amount;
            }
            $paymentInstructions = config('rollrock.payment_instructions', '');
            $copyMessage = "Hi kak, Kami mau info bahwa orderan {$this->order->event->name} dibawah ini sudah tiba ya :-)
Berikut kami lampirkan untuk Outstanding Payment nya :\n\n" . $itemsList .
                "
DP : Rp. " . number_format($this->order->totalDownPaymentNotDeposit(), 2, ',', '.') .
                "
DEPOSIT : Rp. " . number_format($this->order->totalDeposit(), 2, ',', '.') . " | Refund: Rp. " . number_format($this->order->refunds()->sum('amount')) . " | Sisa : Rp. " . number_format($this->remainingAmount - $this->order->shipping_price - $this->order->insurance, 2, ',', '.') .
                "
Ongkir : Rp. " . number_format($this->order->shipping_price, 2, ',', '.') .
                "
Asuransi : Rp. " . number_format($this->order->insurance, 2, ',', '.') .
                "
*Total Payment : Rp. " . number_format($this->remainingAmount, 2, ',', '.') . "*

{$paymentInstructions}
*NOTE : LN {$this->order->event->name} - {$customer_first_name}*

Please Mention Note In Payment Info
___

Tolong di info TRANSFER ATAS NAMA siapa ya terimakasih :-)";
        }
        return view('livewire.create-sales-order', ['copyMessage' => $copyMessage]);
    }

    public function createOrder()
    {
        $this->resetErrorBag();

        try {
            if ($this->downPaymentConfirmed && ($this->totalAmount < $this->sumPayments)) {
                $this->addError('totalAmount', 'The total sales order cannot be less than the total amount already paid.');
                return;
            } else {
                $validatedData = $this->validate([
                    'customer_id' => 'required|integer|exists:customers,id',
                    'event_id' => 'required|integer|exists:events,id',
                    'sales_type_id' => 'required|integer',
                    'status' => 'required|string',
                    'address' => 'string|max:255',
                    'phone_number' => 'string|max:20',
                    'is_installment' => 'boolean',
                    'installment' => 'nullable|integer',
                    'due_date' => 'nullable|date',
                    'proofOfPayment' => 'nullable|image|mimes:jpeg,png,gif|max:1024',
                    'payment_date' => 'required|date', // New validation rule
                    'remarks' => 'nullable|string|max:255', // New validation rule
                    'order_date' => 'required|date',
                ]);

                // Generate the sales order number
                if (!$this->order->sales_order_number) {
                    $validatedData['sales_order_number'] = $this->generateSalesOrderNumber();
                } else {
                    $validatedData['sales_order_number'] = $this->order->sales_order_number;
                }

                //recalculate amount just in case
                $totalItemsAmount = array_reduce($this->items, function ($carry, $item) {
                    if (!empty($item['is_canceled'])) {
                        return $carry; // Skip canceled items
                    }

                    return $carry + (floatval($item['price']) * intval($item['quantity']));
                }, 0);

                $this->totalAmount = $totalItemsAmount + ($this->shipping_price ? floatval($this->shipping_price) : 0) + ($this->insurance ? floatval($this->insurance) : 0);

                // Calculate the remaining amount.
                $this->remainingAmount = $this->totalAmount - $this->sumPayments;

                // Add total_amount to the validated data
                $validatedData['shipping_price'] = $this->shipping_price ?? 0;
                $validatedData['insurance'] = $this->insurance ?? 0;
                $validatedData['total_amount'] = $this->totalAmount;

                if (count($this->items) == 0) {
                    $this->addError('product', 'Please add products for this sales order.');
                } else {
                    $order_id = '';
                    DB::beginTransaction();

                    if ($this->isEditing) {
                        $validatedData['updated_by'] = Auth::user()->id;
                        $this->order->update($validatedData);
                        $order_id = $this->order->id;
                        // dd($this->items);

                        // Update existing SalesOrderItems and handle deletions
                        foreach ($this->order->salesOrderItems as $existingItem) {
                            $found = false;
                            // dd($this->items);
                            foreach ($this->items as $newItem) {
                                if (isset($newItem['id']) && $newItem['id'] == $existingItem->id) {
                                    $found = true;
                                    break;
                                }
                            }

                            // If the existing item is not found in the current items list
                            // and it's already fulfilled, update stock availability
                            if (!$found) {
                                if ($existingItem->stock_fulfilled > 0) {
                                    $productID = $existingItem->product_id;
                                    $stockFulfilled = $existingItem->stock_fulfilled;

                                    // Find the Stock record based on the product ID
                                    $stock = Stock::where('product_id', $productID)->first();

                                    // Update stock_booked
                                    if ($stock) {
                                        if ($stock->stock_booked > 0) {
                                            $stock->stock_booked -= $stockFulfilled;
                                        }
                                        $stock->save();
                                    }

                                    $pullingStocks = PullingStock::where('sales_order_item_id', $existingItem->id)->get();
                                    // dd($pullingStocks);
                                    foreach ($pullingStocks as $pullingStock) {
                                        $pullingStock->update(['sales_order_item_id' => null]);
                                    }
                                }
                                $existingItem->delete();
                            }
                        }
                        foreach ($this->items as $item) {
                            $salesOrderItem = SalesOrderItem::updateOrCreate(
                                [
                                    'sales_order_id' => $order_id,
                                    'product_id' => $item['product_id'],
                                ],
                                [
                                    'quantity' => $item['quantity'],
                                    'price' => $item['price'] ?? 0,
                                    'total_amount' => $item['price'] * $item['quantity'],
                                    'updated_by' => Auth::user()->id,
                                ]
                            );
                        }
                    } else {
                        $validatedData['created_by'] = Auth::user()->id;
                        $salesOrder = $this->order->create($validatedData);
                        $order_id = $salesOrder->id;
                        $this->order_id = $order_id;
                        $this->reset(['order']);

                        foreach ($this->items as $item) {
                            $salesOrderItem = SalesOrderItem::create([
                                'sales_order_id' => $order_id,
                                'product_id' => $item['product_id'],
                                'quantity' => $item['quantity'],
                                'price' => $item['price'] ?? 0,
                                'total_amount' => $item['price'] * $item['quantity'],
                                'created_by' => Auth::user()->id,
                                'updated_by' => Auth::user()->id,
                            ]);
                        }
                    }

                    if ($this->downPaymentAmount > 0) {
                        $depositAmount = 0;
                        $createPayment = true;
                        $earliestPayment = Payment::where('sales_order_id', $this->order_id)
                            ->where('is_dp', true)
                            ->orderBy('payment_date', 'asc')
                            ->first();

                        if ($this->useDeposit) {
                            if ($earliestPayment) {
                                // give error, because it will mess up with deposit
                                $this->dispatchBrowserEvent('showToast', [
                                    'type' => 'error',
                                    'message' => 'A down payment already exists. Please remove it manually before recreating the down payment using customer deposit.',
                                ]);
                                return;
                            }
                            if ($this->downPaymentAmount > $this->customerDepositBalance) {
                                $createPayment = false;
                                $this->emit('openModal', 'confirm-deposit-modal', [
                                    'customerId' => $this->customer_id,
                                    'totalAmount' => $this->downPaymentAmount,
                                ]);
                                return;
                            } else {
                                $depositAmount = $this->downPaymentAmount;
                                $remainingToPay = 0;
                                $masterDeposit = MasterDeposit::firstOrCreate(
                                    ['customer_id' => $this->customer_id],
                                    ['total_in' => 0, 'total_out' => 0, 'balance' => 0]
                                );

                                $masterDeposit->total_out += $depositAmount;
                                $masterDeposit->balance -= $depositAmount;
                                $masterDeposit->save();

                                DepositTransaction::create([
                                    'master_deposit_id' => $masterDeposit->id,
                                    'sales_order_id' => $order_id,
                                    'type' => 'out',
                                    'source' => 'dp',
                                    'description' => 'Down Payment for SO #' . $validatedData['sales_order_number'],
                                    'amount' => $depositAmount,
                                    'balance_after' => $masterDeposit->balance,
                                    'created_by' => Auth::user()->id,
                                    'updated_by' => Auth::user()->id,
                                ]);

                                $this->remarks = 'Down payment of Rp. ' . number_format($depositAmount, 0, ',', '.') . ' paid using deposit.';
                            }
                        }

                        if ($createPayment) {
                            $paymentUrl = "";

                            // Handle file upload and save payment details to the database
                            if ($this->proofOfPayment) {
                                $paymentPicturePath = $this->proofOfPayment->store('payment_pictures', 'public');
                                $paymentUrl = Storage::url($paymentPicturePath);
                            }

                            if ($earliestPayment) {
                                // Update the earliest payment
                                if ($paymentUrl != "") {
                                    $earliestPayment->update([
                                        'proof_of_payment_url' => $paymentUrl
                                    ]);
                                }
                                $earliestPayment->update([
                                    'amount' => $this->downPaymentAmount,
                                    'account_name' => $this->accountName,
                                    'account_number' => $this->accountNumber,
                                    'payment_date' => $this->payment_date,
                                    'remarks' => $this->remarks,
                                    'updated_by' => Auth::user()->id,
                                ]);
                            } else {
                                // Create a new payment entry
                                Payment::create([
                                    'sales_order_id' => $order_id, // Reference to the Sales Order
                                    'proof_of_payment_url' => $paymentUrl, // Handle file upload
                                    'amount' => $this->downPaymentAmount,
                                    'account_name' => $this->accountName,
                                    'account_number' => $this->accountNumber,
                                    'payment_date' => $this->payment_date,
                                    'remarks' => $this->remarks,
                                    'is_dp' => true,
                                    'is_deposit' => $depositAmount ? $this->useDeposit : false,
                                    'created_by' => Auth::user()->id,
                                    'updated_by' => Auth::user()->id,
                                    'deposit_amount' => $depositAmount,
                                ]);
                            }
                        }
                    }

                    DB::commit();

                    if ($this->isEditing) {
                        $this->logSalesOrder($this->order->id, 'Sales order updated');
                        session()->flash('success_message',  'Sales order has been successfully updated.');
                    } else {
                        $this->logSalesOrder($salesOrder->id, 'Sales order created');
                        session()->flash('success_message',  'Sales order has been successfully saved.');
                    }

                    return redirect()->route('sales-orders'); // or any other route you prefer
                }
            }
        } catch (ValidationException $e) {
            // If validation fails, you can catch the exception and handle it here.
            $errors = $e->validator->errors();

            // You can do something with the errors, like displaying them in the UI.
            foreach ($errors->keys() as $field) {
                foreach ($errors->get($field) as $error) {
                    $this->addError($field, $error); // Add an error for the specific field
                }
            }
        }
    }

    public function addDeposit()
    {
        $dpFromDeposit = $this->customerDepositBalance;
        $salesOrder = SalesOrder::find($this->order_id);

        // 1. Deduct deposit
        if ($dpFromDeposit > 0) {
            $paymentUrl = "";

            // Handle file upload and save payment details to the database
            if ($this->proofOfPayment) {
                $paymentPicturePath = $this->proofOfPayment->store('payment_pictures', 'public');
                $paymentUrl = Storage::url($paymentPicturePath);
            }

            Payment::create([
                'sales_order_id' => $this->order->id,
                'proof_of_payment_url' => $paymentUrl, // Handle file upload
                'amount' => $this->downPaymentAmount,
                'account_name' => $this->accountName,
                'account_number' => $this->accountNumber,
                'is_deposit' => true,
                'is_dp' => true,
                'payment_date' => $this->payment_date,
                'remarks' => 'Down payment Rp. ' . number_format($dpFromDeposit, 0, ',', '.') . ' paid by deposit.',
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::user()->id,
                'deposit_amount' => $dpFromDeposit,
            ]);
            // make usedeposit false again
            $this->useDeposit = false;
        }

        // Deduct deposit
        $masterDeposit = MasterDeposit::firstOrCreate(
            ['customer_id' => $this->customer_id],
            ['total_in' => 0, 'total_out' => 0, 'balance' => 0]
        );

        $masterDeposit->total_out += $dpFromDeposit;
        $masterDeposit->balance -= $dpFromDeposit;
        $masterDeposit->save();

        DepositTransaction::create([
            'master_deposit_id' => $masterDeposit->id,
            'sales_order_id' => $this->order_id,
            'type' => 'out',
            'source' => 'dp',
            'description' => 'Down Payment for SO #' . $salesOrder->sales_order_number,
            'amount' => $dpFromDeposit,
            'balance_after' => $masterDeposit->balance,
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);

        return redirect()->route('sales-orders'); // or any other route you prefer
    }

    private function generateSalesOrderNumber()
    {
        // Define a prefix, e.g., 'SO-RRK'
        $prefix = 'SO-RRK';

        // Get the current year and month in 'yyyymm' format
        $currentYearMonth = now()->format('Ym');
        // Count the number of sales orders created in the current month
        $countForCurrentMonth = SalesOrder::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->lockForUpdate() // Prevents other transactions from reading the same data until the current transaction is committed
            ->count();

        do {
            // Get the count with leading zeros
            $counter = str_pad($countForCurrentMonth + 1, 4, '0', STR_PAD_LEFT);

            // Combine the prefix, year, month, and counter to create the sales order number
            $salesOrderNumber = $prefix . $currentYearMonth . $counter;

            // Check if the sales order number already exists
            $exists = SalesOrder::where('sales_order_number', $salesOrderNumber)->exists();

            // Increment the count in case the number already exists
            $countForCurrentMonth++;
        } while ($exists); // Repeat until a unique number is found

        return $salesOrderNumber;
    }

    public function updatedSearch()
    {
        $this->products = Product::where('is_active', true)
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('upc', 'like', '%' . $this->search . '%')
                    ->orWhere('internal_barcode', 'like', '%' . $this->search . '%');
            })->take(100)->get();
    }

    public function addItem($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $productExists = false;
            foreach ($this->items as $key => $item) {
                if ($item['product_id'] == $product->id) {
                    // Product exists, so just increase the quantity
                    $this->items[$key]['quantity'] += 1;
                    $productExists = true;
                    break;
                }
            }

            if (!$productExists) {
                // Add new item

                $this->items[] = [
                    'id' => null,
                    'product_id' => $product->id,
                    'upc' => $product->upc,
                    'category' => $product->category->name,
                    'brand' => $product->brand->name,
                    'name' =>  $product->name,
                    'color' => $product->color,
                    'size' => $product->size,
                    'quantity' => 1,
                    'price' => $product->price_ig ?? 0,
                    'is_fulfilled' => false,
                    'picture_url' => $product->picture_url,
                    'is_canceled' => false,
                    'reason' => '',
                ];
            }
            $this->search = ''; // Reset the search.
            $this->products = []; // Reset the search results.
            $this->calculateTotalAmount();
        }
    }

    public function removeItem($index)
    {
        $item = $this->items[$index];
        if ($this->order_id) {
            SalesOrderItemLog::create([
                'sales_order_id' => $this->order_id,
                'sales_order_item_id' => $item['id'],
                'product_id' => $item['product_id'], // Use the product ID for one of the items
                'action' => 'removed',
                'reason' => 'hard delete from user',
                'user_id' => Auth::user()->id,
            ]);
        }
        unset($this->items[$index]);
        $this->items = array_values($this->items); // Re-index the array.
        //Add to log

        $this->calculateTotalAmount(); // Recalculate total amount after removing an item.
    }

    public function updatedItems()
    {
        $this->calculateTotalAmount();
    }

    public function updatedShippingPrice($value)
    {
        $this->shipping_price = $value;
        $this->order->shipping_price = $value;

        $this->calculateTotalAmount();
    }

    public function updatedInsurance($value)
    {
        $this->insurance = $value;
        $this->order->insurance = $value;

        $this->calculateTotalAmount();
    }

    private function calculateTotalAmount($checkDownPayment = true)
    {
        $totalItemsAmount = array_reduce($this->items, function ($carry, $item) {
            if (!empty($item['is_canceled'])) {
                return $carry; // Skip canceled items
            }

            return $carry + (floatval($item['price']) * intval($item['quantity']));
        }, 0);

        $this->totalAmount = $totalItemsAmount + ($this->shipping_price ? floatval($this->shipping_price) : 0) + ($this->insurance ? floatval($this->insurance) : 0);

        if (!$this->downPaymentConfirmed && $checkDownPayment) {
            $this->displayDownPaymentAmount = round($this->totalAmount * 0.5);
            $this->downPaymentAmount = $this->displayDownPaymentAmount;
        }
        // Calculate the remaining amount.
        $this->remainingAmount = $this->totalAmount - $this->sumPayments;
    }

    public function customerChanged()
    {
        if ($this->customer_id) {
            $customer = Customer::find($this->customer_id);

            if ($customer) {
                $this->address = $customer->address;
                $this->phone_number = $customer->phone;
                $this->accountName = $customer->account_name;
                $this->accountNumber = $customer->account_number;
                $this->shipping_price = $customer->shipping_fee ?? 0;
                $this->customerDepositBalance = $customer->getDepositBalance();
            }
        }
    }

    public function cancelItem()
    {
        $this->refreshProduct();
        $this->calculateTotalAmount(false);
    }

    public function refreshCustomer($newCustomer)
    {
        // Fetch the customers again or reset the state
        $this->customers = Customer::all(); // Or whatever logic you use to get customers

        $this->emit('refreshSelect2', ['id' => $newCustomer['id'], 'name' => $newCustomer['name'], 'phone' => $newCustomer['phone']]);
    }

    public function refreshProduct()
    {
        $this->populateItems($this->order->salesOrderItems);
    }

    public function payAll()
    {
        $this->downPaymentAmount = $this->totalAmount;
    }

    private function logSalesOrder($salesOrderId, $description)
    {
        SalesOrderLog::create([
            'sales_order_id' => $salesOrderId,
            'description' => $description,
            'status' => $this->pageStatus,
            'user_id' => Auth::id(),
        ]);
    }
}
