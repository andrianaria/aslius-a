<?php

namespace App\Http\Livewire;

use App\Models\Event;
use Livewire\Component;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Stock;
use App\Models\StockMovementLog;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CreatePurchaseOrder extends Component
{
    public $events;
    public $status = 'new';
    public $shipping_price = 0;
    public $logistics;
    public $is_paid = false;
    public $is_canceled = false;
    public $isEditing = false;
    public $order_id;
    public $warehouse_id = 1;
    public $order;
    public $isPublished = false;

    public $search = '';
    public $items = []; // Holds Purchase Order Items.
    public $products; // Holds available products to be added.
    public $totalAmount = 0;
    public $productsAmount = 0;
    public $warehouses;
    public $event_id;
    public $totalQty = 0;

    public function mount($order_id = null)
    {
        // $this->products = Product::where('is_active', true)
        //     ->get();
        $this->warehouses = Warehouse::all();
        $this->events = Event::where('is_active', true)->orderBy('date', 'desc')->get();

        if ($order_id) {
            $this->order = PurchaseOrder::find($order_id);
            $this->event_id = $this->order->event_id;
            $this->shipping_price = $this->order->shipping_price;
            $this->populateItems($this->order->purchaseOrderItems);
            $this->productsAmount = $this->order->products_amount;
            $this->totalAmount = $this->order->total_amount;
            $this->isPublished = $this->order->is_published;
            $this->isEditing = true;
        } else {
            $this->order = new PurchaseOrder();
            if ($this->event_id) {
                $this->order->event_id = $this->event_id;
            }
        }
    }

    public function populateItems($items)
    {
        foreach ($items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $this->items[] = [
                    'product_id' => $product->id, 'upc' => $product->upc, 'name' =>
                    $product->category->name . ' - ' . $product->brand->name . ' - ' . $product->name .  ' (' . $product->color . ' - ' . $product->size . ')',
                    'quantity' => $item->quantity, 'purchase_price' => $product->purchase_price
                ];
                $this->totalQty += $item->quantity;
                $this->search = ''; // Reset the search.
            }
        }
    }

    public function render()
    {
        return view('livewire.create-purchase-order');
    }

    public function createOrder($isPublished = false)
    {
        $this->resetErrorBag();
        // dd($this->order);
        try {
            $validatedData = $this->validate([
                'warehouse_id' => 'required|integer|exists:warehouses,id',
                'event_id' => 'required|integer|exists:events,id',
                'status' => 'required|string',
                'shipping_price' => 'numeric'
            ]);

            if (!$this->isEditing) {
                // Generate the purchase order number
                $validatedData['order_number'] = $this->generatePurchaseOrderNumber();
            }

            $validatedData['products_amount'] = $this->productsAmount;
            // Add total_amount to the validated data
            $validatedData['total_amount'] = $this->totalAmount;

            if (count($this->items) == 0) {
                $this->addError('product', 'Please add product for this purchase order.');
            } else {
                $order_id = '';
                if ($this->isEditing) {
                    $validatedData['updated_by'] = Auth::user()->id;
                    $this->order->update($validatedData);
                    $order_id = $this->order->id;
                    // Delete existing PurchaseOrderItems associated with this order
                    PurchaseOrderItem::where('purchase_order_id', $this->order->id)->delete();
                } else {
                    $validatedData['merchant_id'] = Auth::user()->merchant_id;
                    $validatedData['created_by'] = Auth::user()->id;
                    $validatedData['updated_by'] = Auth::user()->id;
                    $purchaseOrder = PurchaseOrder::create($validatedData);
                    $order_id = $purchaseOrder->id;
                    $this->reset(['order']);
                }

                // Create PurchaseOrderItems for each item
                foreach ($this->items as $item) {
                    // dd($item);
                    $po_item = PurchaseOrderItem::create([
                        'purchase_order_id' => $order_id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['purchase_price'] ?? 0,
                        'total_amount' => $item['purchase_price'] ?? 0 * $item['quantity'],
                        'created_by' => Auth::user()->id,
                        'updated_by' => Auth::user()->id,
                    ]);

                    // Create a stock movement log
                    if ($isPublished) {

                        if (!$this->isEditing) {
                            $orderNumber = $validatedData['order_number'];
                        } else {
                            $orderNumber = $this->order->order_number;
                        }

                        $remarks = 'Stock ' . $po_item->product->name . ' for ' . $item['quantity'] . ' pcs are added from receiving list ' . $orderNumber;

                        StockMovementLog::create([
                            'warehouse_id' => $validatedData['warehouse_id'],
                            'destination_warehouse_id' => $validatedData['warehouse_id'],
                            'product_id' => $item['product_id'], // Use the product ID for one of the items
                            'quantity' => $item['quantity'], // Calculate total quantity
                            'status' => 'in_stock',
                            'remarks' => $remarks,
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::user()->id,
                        ]);

                        // Check if stock for this product in the warehouse exists
                        $stock = Stock::where('warehouse_id', $validatedData['warehouse_id'])
                            ->where('product_id', $item['product_id'])
                            ->first();

                        if ($stock) {
                            // Stock exists, update stock in hand
                            $stock->updated_by = Auth::user()->id;
                            $stock->stock_in_hand += $item['quantity'];
                            $stock->save();
                        } else {
                            // Stock doesn't exist, create a new stock record
                            Stock::create([
                                'warehouse_id' => $validatedData['warehouse_id'],
                                'product_id' => $item['product_id'],
                                'stock_in_hand' => $item['quantity'],
                                'created_by' => Auth::user()->id,
                                'updated_by' => Auth::user()->id,
                                // Add other stock fields as needed
                            ]);
                        }
                    }
                }
                if ($isPublished) {
                    $purchaseOrder = PurchaseOrder::where('id', $order_id);
                    $purchaseOrder->update([
                        'is_paid' => true,
                        'is_published' => true,
                        'paid_at' => now(),
                        'updated_by' => Auth::user()->id,
                    ]);
                    // Perform additional actions for published purchase order here
                }

                session()->flash('success_message', $isPublished ? 'US Receiving is saved and published.' : 'US Receiving is saved.');

                return redirect()->route('purchase-orders'); // or any other route you prefer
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

    private function generatePurchaseOrderNumber()
    {
        // Define a prefix, e.g., 'PO-RRK'
        $prefix = 'PO-RRK';

        // Get the current year and month in 'yyyymm' format
        $currentYearMonth = now()->format('Ym');

        // Count the number of purchase orders created in the current month
        $countForCurrentMonth = PurchaseOrder::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        // Get the count with leading zeros
        $counter = str_pad($countForCurrentMonth + 1, 4, '0', STR_PAD_LEFT);

        // Combine the prefix, year, month, and counter to create the purchase order number
        $purchaseOrderNumber = $prefix . $currentYearMonth . $counter;

        return $purchaseOrderNumber;
    }

    public function updatedSearch()
    {
        $this->products = Product::whereNotNull('upc')
            ->where('upc', '!=', '')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('upc', 'like', '%' . $this->search . '%')
                    ->orWhere('internal_barcode', 'like', '%' . $this->search . '%');
            })->take(15)->get();

        $product = Product::where('is_active', true)->where('upc', $this->search)->first();

        if ($product) {
            $this->addItem($product->id);
            $this->emit('playSuccessSound');
        } else {
            $this->emit('playNotFoundSound');
        }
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
                    $this->totalQty += 1;
                    $productExists = true;
                    break;
                }
            }

            if (!$productExists) {
                // Add new item
                array_unshift($this->items, [
                    'product_id' => $product->id,
                    'upc' => $product->upc,
                    'name' => $product->category->name . ' - ' . $product->brand->name . ' - ' . $product->name . ' (' . $product->color . ' - ' . $product->size . ')',
                    'quantity' => 1,
                    'purchase_price' => $product->purchase_price
                ]);
                $this->totalQty += 1;
            }
            $this->search = ''; // Reset the search.
            $this->products = []; // Reset the search results.
            $this->calculateTotalAmount();
        }
    }

    public function removeItem($index)
    {
        $this->totalQty -= $this->items[$index]['quantity'];
        unset($this->items[$index]);
        $this->items = array_values($this->items); // Re-index the array.
        $this->calculateTotalAmount(); // Recalculate total amount after removing an item.
    }

    public function updatedItems($field)
    {
        if (preg_match('/\.product_id$/', $field)) {
            $index = explode('.', $field)[0];
            $product = Product::find($this->items[$index]['product_id']);
            $this->items[$index]['purchase_price'] = $product->purchase_price; // Set price from Product Model (e.g. price_ig, price_live, etc.)
        }

        $this->calculateTotalAmount();
    }

    public function updatedShippingPrice($value)
    {
        // Update the total amount or perform any other action when shipping_price changes.
        $this->calculateTotalAmount();
    }

    private function calculateTotalAmount()
    {
        $totalItemsAmount = array_reduce($this->items, function ($carry, $item) {
            return $carry + (floatval($item['purchase_price']) * intval($item['quantity']));
        }, 0);

        $this->productsAmount = $totalItemsAmount;
        $this->totalAmount = $totalItemsAmount + ($this->shipping_price ? floatval($this->shipping_price) : 0);
    }
}
