<?php

namespace App\Http\Livewire;

use App\Exports\PackingListExport;
use Livewire\Component;
use App\Models\PackingLabel;
use App\Models\PackingLabelItem;
use App\Models\PackingListLog;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovementLog;
use Maatwebsite\Excel\Facades\Excel;

class CreatePackingLabel extends Component
{
    public $packingLabel;
    public $packingLabelId;
    public $packing_label_number = '';
    public $shipping_tracking_number = '';
    public $logistics_name = '';
    public $shipping_price = 0;
    public $shipping_date = null;
    public $eta = null;
    public $shipping_address = '';
    public $total_weight = '';
    public $total_box = 0;
    public $search = '';
    public $items = []; // Holds Sales Order Items.
    public $products; // Holds available products to be added.
    public $isEditing = false;
    public $addToNewBox = false;

    // turn this on to true if we want to check stock
    public $checkStock = true;

    public function mount($packingLabelId = null)
    {
        // $this->products =  Product::whereNotNull('upc')
        //     ->where('upc', '!=', '')
        //     ->where('is_active', true)
        //     ->get();
        $this->packing_label_number = $this->generatePackingLabelNumber();
        if ($packingLabelId) {
            $this->isEditing = true;
            $this->packingLabel = PackingLabel::find($packingLabelId);
            $this->packingLabelId = $this->packingLabel->id;
            $this->packing_label_number = $this->packingLabel->packing_label_number;
            $this->shipping_tracking_number = $this->packingLabel->shipping_tracking_number;
            $this->logistics_name = $this->packingLabel->logistics_name;
            $this->shipping_price = $this->packingLabel->shipping_price;
            $this->eta = $this->packingLabel->eta;
            $this->shipping_date = $this->packingLabel->shipping_date;
            $this->shipping_address = $this->packingLabel->shipping_address;
            $this->total_weight = $this->packingLabel->total_weight;
            $this->total_box = $this->packingLabel->total_box;
            $this->populateItems($this->packingLabel->packingLabelItems);
        } else {
            $this->packingLabel = new PackingLabel();
            $this->packing_label_number = $this->generatePackingLabelNumber();
            $this->packingLabel->packing_label_number = $this->packing_label_number;
            $this->packingLabel->shipping_tracking_number = $this->shipping_tracking_number;
            $this->packingLabel->logistics_name = $this->logistics_name;
            $this->packingLabel->shipping_price = $this->shipping_price;
            $this->packingLabel->shipping_date = $this->shipping_date;
            $this->packingLabel->eta = $this->eta;
            $this->packingLabel->shipping_address = $this->shipping_address;
            $this->packingLabel->total_weight = $this->total_weight;
            $this->packingLabel->total_box = $this->total_box;
            $this->packingLabel->status = 'pending';
        }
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

        $product = Product::whereNotNull('upc')
            ->where('upc', '!=', '')
            ->where('is_active', true)
            ->where('upc', $this->search)->first();


        if (!$product) {
            // Handle the case where the product with the given UPC is not found.
            // You can display an error message or take appropriate action.
            // session()->flash('error_message', 'Tidak ada product dengan id ini');
            //$this->stockUpc = ''; // Reset the input field.
            return;
        }

        $this->addItem($product->id);
    }

    public function store()
    {

        $this->updateTotalBox();

        $data = $this->validate([
            'packing_label_number' => 'required|string',
            'shipping_tracking_number' => 'string',
            'logistics_name' => 'string',
            'shipping_price' => 'numeric',
            'total_weight' => 'nullable|string',
            'total_box' => 'nullable|numeric',
            'shipping_date' => 'nullable|date',
            'shipping_address' => 'nullable|string',
            'eta' => 'nullable|date'
        ]);

        if (count($this->items) == 0) {
            $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => 'Please enter products for this packing label.']);
            return;
        } else {
            // if ($this->isEditing) {
            $this->packingLabel->update($data);
            // } else {
            //     $packingLabel = $this->packingLabel->create($data);
            //     // $this->reset(['packingLabel']);
            // }

            $this->recalculatePackingLabelTotals();

            $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Packing List "' . $data['packing_label_number'] . '" successfully saved.']);

            // return redirect('/packing-labels');
        }
    }

    public function updatedItems($value, $field)
    {
        if ($value === null || $value === '') {
            return;
        }

        $index = explode('.', $field)[0];
        $property = explode('.', $field)[1];
        $item = $this->items[$index];
        $packingLabelItem = PackingLabelItem::find($item['id']);

        if (!$packingLabelItem) {
            return;
        }

        if ($property === 'box') {
            $packingLabelItem->box = $value;
            $packingLabelItem->save();
            $this->items[$index]['box'] = $packingLabelItem->box;
            $this->updateTotalBox();

            return;
        }

        // Check if quantity exceeds available stock

        if ($this->checkStock) {
            $stock = Stock::where('product_id', $item['product_id'])
                ->where('warehouse_id', 1)
                ->first();
            $newQuantityAdded = (int)$value - $packingLabelItem->quantity;

            if ($stock && $newQuantityAdded > $stock->stock_in_hand) {
                $this->items[$index]['quantity'] = (int)$stock->stock_in_hand;
                $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => 'The quantity of this item exceeds the available stock']);
                // Reset the quantity to the available stock
            } else {
                if ($stock) {
                    $packingLabelItem->quantity = $value;
                    $packingLabelItem->save();
                    $this->items[$index]['quantity'] = $packingLabelItem->quantity;

                    PackingListLog::create([
                        'packing_label_id' => $packingLabelItem->packing_label_id,
                        'product_id' => $item['product_id'],
                        // 'purchase_order_item_id' => $purchaseOrderItem ? $purchaseOrderItem->id : null,
                        'action' => 'book',
                        'quantity' => $value,
                        'us_price_tag' => 0,
                        // 'total_cogs' => $purchaseOrderItem ? $purchaseOrderItem->buying_price : 0,
                        // 'total_tax' => $purchaseOrderItem ? $purchaseOrderItem->buying_tax : 0,
                        // 'buying_total' => $purchaseOrderItem ? $purchaseOrderItem->buying_total : 0,
                    ]);
                }
            }
        } else {
            $packingLabelItem->quantity = $value;
            $packingLabelItem->save();
            $this->items[$index]['quantity'] = $packingLabelItem->quantity;

            PackingListLog::create([
                'packing_label_id' => $packingLabelItem->packing_label_id,
                'product_id' => $item['product_id'],
                // 'purchase_order_item_id' => $purchaseOrderItem ? $purchaseOrderItem->id : null,
                'action' => 'book',
                'quantity' => $value,
                'us_price_tag' => 0,
                // 'total_cogs' => $purchaseOrderItem ? $purchaseOrderItem->buying_price : 0,
                // 'total_tax' => $purchaseOrderItem ? $purchaseOrderItem->buying_tax : 0,
                // 'buying_total' => $purchaseOrderItem ? $purchaseOrderItem->buying_total : 0,
            ]);
        }
    }

    public function render()
    {
        return view('livewire.create-packing-label');
    }

    public function addItem($productId)
    {
        $product = Product::find($productId);

        if ($product) {
            if ($product->upc === null) {
                $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => 'Please add UPC Number to this product first before adding it to the packing list.']);
                // session()->flash('error_message', '');
                return;
            }

            // Check if there is sufficient stock
            $stock = Stock::where('product_id', $productId)
                ->where('warehouse_id', 1)
                ->first();

            if ($stock && $stock->stock_in_hand == 0) {
                $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => 'The quantity of this item exceeds the available stock']);
                // Reset the quantity to the available stock
            } else {
                if (!$stock) {
                    $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => 'There is no stock yet available for this item, please do US Receiving first']);
                }
                // Update stock
                if ($stock) {
                    $this->ensurePackingLabelExists();

                    // Find the last box number
                    $lastBox = count($this->items) > 0 ? $this->items[0]['box'] : 1;

                    $productExists = false;
                    $productItemCount = 0;
                    $lastProductKey = null;


                    $itemUpdated = false; // Flag to track if the item was updated

                    // Check if the item already exists in the latest box
                    if (!$this->addToNewBox) {
                        foreach ($this->items as $key => &$item) {
                            if ($item['product_id'] == $product->id && $item['box'] == $lastBox) {
                                $packingLabelItem = PackingLabelItem::find($item['id']);

                                if ($packingLabelItem) {
                                    // optional stock check
                                    if ($this->checkStock) {
                                        $stock = Stock::where('product_id', $product->id)
                                            ->where('warehouse_id', 1)
                                            ->first();

                                        $newQuantity = $packingLabelItem->quantity + 1;

                                        if ($stock && $newQuantity > $stock->stock_in_hand) {
                                            $this->dispatchBrowserEvent('showToast', [
                                                'type' => 'error',
                                                'message' => 'The quantity of this item exceeds the available stock'
                                            ]);
                                            return;
                                        }
                                    }

                                    $packingLabelItem->quantity += 1;
                                    $packingLabelItem->save();

                                    $item['quantity'] = $packingLabelItem->quantity;

                                    PackingListLog::create([
                                        'packing_label_id' => $this->packingLabelId,
                                        'product_id' => $product->id,
                                        'action' => 'book',
                                        'quantity' => 1,
                                        'us_price_tag' => $product->purchase_price,
                                    ]);
                                }

                                $itemUpdated = true;
                                break;
                            }
                        }
                    }

                    // If the item is not found in the latest box, create a new entry
                    if (!$itemUpdated) {
                        //add PackingLabelItem
                        $packingLabelItem = PackingLabelItem::create([
                            'packing_label_id' => $this->packingLabelId,
                            'product_id' => $product->id,
                            'product_name' => $product->category->name . ' - ' . $product->brand->name . ' - ' . $product->name . ' (' . $product->color . ' - ' . $product->size . ')',
                            'product_upc' => $product->upc,
                            'quantity' => 1,
                            'box' =>  $this->addToNewBox ? $lastBox + 1 : $lastBox,
                            // 'subtotal_cogs' => $purchaseOrderItem ? $purchaseOrderItem->buying_price : 0,
                            // 'total_tax' => $purchaseOrderItem ? $purchaseOrderItem->buying_tax : 0,
                            // 'total_cogs' => $purchaseOrderItem ? $purchaseOrderItem->buying_total : 0,
                            'total_us_price' => $product->purchase_price,
                            // 'purchase_order_item_id' => $purchaseOrderItem ? $purchaseOrderItem->id : null,
                        ]);


                        PackingListLog::create([
                            'packing_label_id' => $this->packingLabelId,
                            'product_id' => $productId,
                            // 'purchase_order_item_id' => $purchaseOrderItem ? $purchaseOrderItem->id : null,
                            'action' => 'book',
                            'quantity' => 1,
                            'us_price_tag' => $product->purchase_price,
                            // 'total_cogs' => $purchaseOrderItem ? $purchaseOrderItem->buying_price : 0,
                            // 'total_tax' => $purchaseOrderItem ? $purchaseOrderItem->buying_tax : 0,
                            // 'buying_total' => $purchaseOrderItem ? $purchaseOrderItem->buying_total : 0,
                        ]);

                        if (!$productExists) {
                            // Add new item as the first item in the array
                            array_unshift($this->items, [
                                'id' => $packingLabelItem->id,
                                'upc' => $product->upc,
                                'product_id' => $product->id,
                                'name' => $product->name,
                                'description' => $product->description,
                                'size' => $product->size,
                                'color' => $product->color,
                                'category' => $product->category->name,
                                'brand' => $product->brand->name,
                                'quantity' => 1,
                                'box' => $this->addToNewBox ? $lastBox + 1 : $lastBox, // Assign the last box number
                                'price' => $product->purchase_price,
                                // 'buying_price' => $purchaseOrderItem ? $purchaseOrderItem->buying_price : 0,
                                // 'buying_tax' => $purchaseOrderItem ? $purchaseOrderItem->buying_tax : 0,
                                // 'buying_total' => $purchaseOrderItem ? $purchaseOrderItem->buying_total : 0
                            ]);
                        }
                    }

                    $this->search = ''; // Reset the search.
                    $this->addToNewBox = false;

                    // Update the stock_booked field in purchase_order_items, enable this if us receiving is mandatory
                    // $purchaseOrderItem->stock_booked += 1;
                    // $purchaseOrderItem->save();
                    // $stock->stock_booked += 1;
                    // $stock->save();
                }
                $this->updateTotalBox();
                $this->recalculatePackingLabelTotals();
            }
        }
    }

    private function ensurePackingLabelExists(): void
    {
        if ($this->packingLabelId && $this->packingLabel->exists) {
            return;
        }

        if (PackingLabel::where('packing_label_number', $this->packing_label_number)->exists()) {
            $this->packing_label_number = $this->generatePackingLabelNumber();
        }

        $this->packingLabel->packing_label_number = $this->packing_label_number;
        $this->packingLabel->shipping_tracking_number = $this->shipping_tracking_number;
        $this->packingLabel->logistics_name = $this->logistics_name;
        $this->packingLabel->shipping_price = $this->shipping_price;
        $this->packingLabel->shipping_date = $this->shipping_date;
        $this->packingLabel->eta = $this->eta;
        $this->packingLabel->shipping_address = $this->shipping_address;
        $this->packingLabel->total_weight = $this->total_weight;
        $this->packingLabel->total_box = $this->total_box;
        $this->packingLabel->status = 'pending';
        $this->packingLabel->save();
        $this->packingLabelId = $this->packingLabel->id;
    }

    private function generatePackingLabelNumber()
    {
        // Define a prefix, e.g., 'CI AU'
        $prefix = 'CI AU';
        $postfix = ' HL';

        // Get the current year and month in 'yyyymm' format
        $currentYearMonth = now()->format('Ymd');

        // Count the number of sales orders created in the current month
        $countForCurrentMonth = PackingLabel::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->lockForUpdate() // Prevents other transactions from reading the same data until the current transaction is committed
            ->count();

        do {
            // Get the count with leading zeros
            $counter = str_pad($countForCurrentMonth + 1, 4, '0', STR_PAD_LEFT);

            // Combine the prefix, year, month, and counter to create the sales order number
            $packingLabelNumber = $prefix . $currentYearMonth . $counter . $postfix;

            // Check if the sales order number already exists
            $exists = PackingLabel::where('packing_label_number', $packingLabelNumber)->exists();

            // Increment the count in case the number already exists
            $countForCurrentMonth++;
        } while ($exists); // Repeat until a unique number is found

        return $packingLabelNumber;
    }

    public function removeItem($index)
    {
        $item = $this->items[$index];
        $packingLabelId = $this->packingLabelId;
        $box = $item['box'];
        $upc = $item['upc'];
        $productId = $item['product_id'];

        // Get the PackingLabelItems to be removed
        $packingLabelItems = PackingLabelItem::where('packing_label_id', $packingLabelId)
            ->where('box', $box)
            ->where('product_upc', $upc)
            ->where('product_id', $productId)
            ->get();

        foreach ($packingLabelItems as $packingLabelItem) {
            // Reduce stock_booked in purchase_order_items
            // Disable, because we only need to reduce stock, not
            // $purchaseOrderItem = PurchaseOrderItem::find($packingLabelItem->purchase_order_item_id);
            // if ($purchaseOrderItem) {
            //     $purchaseOrderItem->stock_booked -= 1;
            //     $purchaseOrderItem->save();
            // }

            // Reduce stock_booked in stocks
            $stock = Stock::where('product_id', $packingLabelItem->product_id)
                ->where('warehouse_id', 1)
                ->first();
            if ($stock) {
                if ($stock->stock_booked > 0) {
                    $stock->stock_booked -= 1;
                }
                $stock->save();
            }

            // Create packing list log
            PackingListLog::create([
                'packing_label_id' => $packingLabelId,
                'product_id' => $packingLabelItem->product_id,
                'purchase_order_item_id' => $packingLabelItem->purchase_order_item_id,
                'action' => 'remove',
                'quantity' => $packingLabelItem->quantity,
                'us_price_tag' => $packingLabelItem->us_price_tag ?? 0,
                'total_cogs' => $packingLabelItem->total_cogs ?? 0,
                'total_tax' => $packingLabelItem->total_tax ?? 0,
                'buying_total' => $packingLabelItem->buying_total ?? 0,
            ]);

            // Delete the PackingLabelItem
            $packingLabelItem->delete();
        }
        $this->recalculatePackingLabelTotals();

        unset($this->items[$index]);
        $this->updateTotalBox();
        $this->items = array_values($this->items); // Re-index the array.
    }

    public function populateItems($items)
    {

        foreach ($items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $this->items[] = [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'upc' => $item->product_upc,
                    'category' => $product->category->name,
                    'brand' => $product->brand->name,
                    'name' => $product->name,
                    'size' => $product->size,
                    'color' => $product->color,
                    'box' => $item->box,
                    'quantity' => $item->quantity,
                    'price' => $product->purchase_price,
                ];
                $this->search = ''; // Reset the search.
            }
        }
        // $groupedItems = [];

        // foreach ($items as $item) {
        //     $product = Product::find($item->product_id);
        //     if ($product) {
        //         $key = $item->product_id . '-' . $item->box;

        //         if (!isset($groupedItems[$key])) {
        //             $groupedItems[$key] = [
        //                 'id' => $item->id,
        //                 'product_id' => $item->product_id,
        //                 'upc' => $item->product_upc,
        //                 'category' => $product->category->name,
        //                 'brand' => $product->brand->name,
        //                 'name' => $product->name,
        //                 'size' => $product->size,
        //                 'color' => $product->color,
        //                 'box' => $item->box,
        //                 'quantity' => 0, // Initialize quantity to 0
        //                 'price' => $product->purchase_price,
        //             ];
        //         }

        //         $groupedItems[$key]['quantity'] += $item->quantity;
        //     }
        // }

        // // Convert grouped items to indexed array
        // $groupedItems = array_values($groupedItems);

        // // Sort items by 'box' in descending order
        // usort($groupedItems, function ($a, $b) {
        //     return $b['box'] <=> $a['box'];
        // });

        // $this->items = $items; //groupedItems; // Set the items array with grouped and sorted items
        // $this->search = ''; // Reset the search.
    }

    public function markAsShipped()
    {
        $this->packingLabel = PackingLabel::find($this->packingLabelId);

        $packingLabelItems = $this->packingLabel->packingLabelItems;


        foreach ($packingLabelItems as $item) {
            // $purchaseOrderItem = PurchaseOrderItem::find($item->purchase_order_item_id);
            $stock = Stock::where('product_id', $item->product_id)->where('warehouse_id', 1)->first();

            //Disable because we no longer check from purchase order item
            // if ($purchaseOrderItem) {
            //     // 1. Update purchase_order_items
            //     $purchaseOrderItem->stock_booked -= $item->quantity;
            //     $purchaseOrderItem->stock_released += $item->quantity;
            //     $purchaseOrderItem->save();
            // }

            // 2. Update stock table only if stock available
            if ($stock) {
                if ($stock->stock_booked > 0) {
                    $stock->stock_booked -= $item->quantity;
                }
                $stock->stock_released += $item->quantity;
                if ($stock->stock_in_hand > 0) {
                    $stock->stock_in_hand -= $item->quantity;
                }
                $stock->stock_in_transit += $item->quantity;
                $stock->save();
            }
        }

        $this->packingLabel->status = 'shipped';
        $this->packingLabel->save();

        $this->recalculatePackingLabelTotals();

        $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Packing List marked as shipped.']);

        return redirect('/packing-labels');
    }

    private function updateTotalBox()
    {
        // Logic to update the total number of boxes
        $this->total_box = count(array_unique(array_column($this->items, 'box')));
    }

    private function recalculatePackingLabelTotals()
    {
        $packingLabel = PackingLabel::find($this->packingLabelId);
        $items = PackingLabelItem::where('packing_label_id', $this->packingLabelId)->get();

        $subtotalCogs = $items->sum('subtotal_cogs');
        $totalTax = $items->sum('total_tax');
        $totalCogs = $items->sum('total_cogs');
        $totalUsPrice = $items->sum('total_us_price');

        $packingLabel->subtotal_cogs = $subtotalCogs;
        $packingLabel->total_tax = $totalTax;
        $packingLabel->total_cogs = $totalCogs;
        $packingLabel->total_us_price = $totalUsPrice;
        $packingLabel->save();
    }

    public function download()
    {
        $response = Excel::download(new PackingListExport($this->packingLabelId), 'packing_list_' . $this->packing_label_number . '.xlsx');
        ob_end_clean();
        return $response;
    }
}
