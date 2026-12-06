<?php

namespace App\Http\Livewire;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Event;
use App\Models\JktReceiving;
use App\Models\Product;
use App\Models\PullingStock;
use App\Models\SalesOrderItem;
use App\Models\SalesOrderItemPullStock;
use App\Models\Stock;
use App\Models\StockMovementLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PullingStockProcess extends Component
{
    use \App\Support\RemembersFilters;

    public $stockUpc = '';

    public $items = []; // Holds Sales Order Items.

    public $salesOrderItems;

    public $product;

    public $selectedItemId;

    public $pullingStockDate;

    public $filteredPullingStocks;

    public $userId;

    public $eventId = '';

    public $categoryId = '';

    public $brandId = '';

    public $events;

    public $categories;

    public $brands;

    public $totalItems;

    public $selectedItem;

    public $sortBy = 'received_at';

    public $sortDirection = 'desc';

    protected $listeners = ['confirmPullStock'];

    public function pullStock()
    {
        $salesOrderItem = SalesOrderItem::find($this->selectedItemId);
        $label = $this->generateLabel($salesOrderItem);

        // Get Stock qty to pull
        $stockToPull = $salesOrderItem->quantity - $salesOrderItem->stock_fulfilled;

        // Find the Stock record based on the product ID
        $stock = Stock::where('product_id', $salesOrderItem->product_id)
            ->where('warehouse_id', 2)
            ->first();

        if (! $stock || $stock->stock_in_hand <= 0) {
            $this->dispatchBrowserEvent('showToast', [
                'type' => 'error',
                'message' => 'No stock available for this product. Please receive stock first.',
            ]);

            return;
        }

        $actualPulledQty = min($stockToPull, $stock->stock_in_hand);

        // Notify if it's partial
        if ($actualPulledQty < $stockToPull) {
            $this->dispatchBrowserEvent('confirmPartialPull', [
                'actualPulledQty' => $actualPulledQty,
                'stockToPull' => $stockToPull,
                'selectedItemId' => $this->selectedItemId,
            ]);

            return;
        } else {
            $this->confirmPullStock($actualPulledQty);
        }
    }

    public function confirmPullStock($actualPulledQty)
    {
        $salesOrderItem = SalesOrderItem::find($this->selectedItemId);
        $label = $this->generateLabel($salesOrderItem);

        // Get and update stock
        $stock = Stock::where('product_id', $salesOrderItem->product_id)
            ->where('warehouse_id', 2)
            ->first();

        for ($i = 0; $i < $actualPulledQty; $i++) {
            // Get the earliest JktReceiving record
            $jktReceiving = JktReceiving::where('product_id', $salesOrderItem->product_id)
                ->where('is_pulled', false)
                ->orderBy('received_at', 'asc')
                ->first();

            $jktReceivingId = $jktReceiving ? $jktReceiving->id : null;
            $packingLabelItemId = $jktReceiving ? $jktReceiving->packing_label_item_id : null;

            if ($jktReceiving) {
                // Mark this JktReceiving as pulled
                $jktReceiving->is_pulled = true;
                $jktReceiving->save();
            }
            $pullingStock = PullingStock::create([
                'product_id' => $salesOrderItem->product_id,
                'product_upc' => $salesOrderItem->product->upc,
                'sales_order_id' => $salesOrderItem->salesOrder->id,
                'sales_order_item_id' => $salesOrderItem->id,
                'received_at' => now(),
                'received_by' => auth()->user()->id, // You can customize this as needed.
                'pulling_stock_label' => $label,
                'jkt_receiving_id' => $jktReceivingId,
            ]);

            // Get the ID of the newly created PullingStock record
            $pullingStockId = $pullingStock->id;

            // Create SalesOrderItemPullStock entry
            SalesOrderItemPullStock::create([
                'sales_order_item_id' => $salesOrderItem->id,
                'jkt_receiving_id' => $jktReceivingId,
                'pulling_stock_id' => $pullingStockId,
                'packing_label_item_id' => $packingLabelItemId, // If you have packing label item, assign it here
                'created_by' => auth()->user()->id,
            ]);

            $remarks = 'Stock is pulled for sales order number: '.$salesOrderItem->salesOrder->sales_order_number.
                ' in event : '.$salesOrderItem->salesOrder->event->name.' for product '.$salesOrderItem->product->name.
                ' ordered by: '.$salesOrderItem->salesOrder->customer->name.' with pulling stock id: '.$pullingStockId.
                ' and jkt receiving id '.$jktReceivingId;

            StockMovementLog::create([
                'warehouse_id' => 2,
                'destination_warehouse_id' => 2,
                'product_id' => $salesOrderItem->product_id,
                'quantity' => 1,
                'status' => 'stock_booked',
                'remarks' => $remarks,
            ]);
        }

        // Update sales order item fulfillment
        $salesOrderItem->stock_fulfilled += $actualPulledQty;

        // update is_fulfilled if stock_fulfilled = quantity
        if ($salesOrderItem->stock_fulfilled >= $salesOrderItem->quantity) {
            $salesOrderItem->is_fulfilled = true;
        }
        $salesOrderItem->save();

        // Update stock_booked and reduce stock in hand
        if ($stock) {
            $stock->stock_in_hand -= $actualPulledQty;
            $stock->stock_booked += $actualPulledQty;
            $stock->save();
        }

        $this->filterPullingStocks();
        $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Order for '.$salesOrderItem->salesOrder->customer->name.' with UPC:'.$salesOrderItem->product->upc.' is fulfilled']);

        // Reset the stockUpc input field.
        $this->stockUpc = '';
        $this->product = null;
    }

    public function generateLabel($salesOrderItem)
    {
        return $salesOrderItem->salesOrder->event->name.' '.$salesOrderItem->salesOrder->sales_order_number.' '.$salesOrderItem->salesOrder->customer->name
            .' '.substr($salesOrderItem->salesOrder->customer->phone, -4);
    }

    public function updatedStockUpc($value)
    {
        $this->salesOrderItems = null;
        $this->product = Product::whereNotNull('upc')
            ->where('upc', '!=', '')
            ->where('upc', $value)->where('is_active', true)->first();
        if ($this->product) {
            $this->salesOrderItems = SalesOrderItem::with(['salesOrder', 'product'])
                ->where('is_fulfilled', false)
                ->where('is_canceled', false)
                ->whereHas('product', function ($query) use ($value) {
                    $query->where('upc', 'like', '%'.$value.'%');
                })
                ->whereHas('salesOrder', function ($query) {
                    $query->where('is_canceled', false);
                })
                ->get();

            $this->salesOrderItems = $this->salesOrderItems->sortBy('SalesOrder.order_date');   //fix sort by asc

            if ($this->salesOrderItems && $this->salesOrderItems->count() > 0) {
                $this->selectedItemId = $this->salesOrderItems->first()->id;
                $this->selectedItem = $this->salesOrderItems->first();
            }
            $this->emit('playSuccessSound');
        } else {
            $this->emit('playNotFoundSound');
        }
    }

    public function updatedSelectedItemId($selectedItemId)
    {
        $this->selectedItem = SalesOrderItem::with('salesOrder.event', 'salesOrder.customer')
            ->find($selectedItemId);
    }

    public function render()
    {
        $this->filterPullingStocks();

        return view('livewire.pulling-stock-process', ['users' => User::all()]);
    }

    public function mount()
    {
        $this->userId ??= '';
        $this->events = Event::where('is_active', true)->orderBy('date', 'desc')->get();
        $this->categories = Category::orderBy('name')->get();
        $this->brands = Brand::orderBy('name')->get();
        $this->pullingStockDate ??= now()->toDateString(); // Default to today's date
        $this->filterPullingStocks();
    }

    public function filterPullingStocks()
    {
        $query = PullingStock::with(['product', 'salesOrderItem'])
            ->whereDate('received_at', $this->pullingStockDate)
            ->whereNotNull('sales_order_item_id')
            ->select(
                'product_id',
                'sales_order_id',
                'sales_order_item_id',
                'received_by',
                'pulling_stock_label',
                DB::raw('MAX(id) as id'),
                DB::raw('MAX(received_at) as received_at'),
                DB::raw('COUNT(*) as pulling_qty')
            )
            ->groupBy(
                'product_id',
                'sales_order_id',
                'sales_order_item_id',
                'received_by',
                'pulling_stock_label'
            );
        if ($this->userId) {
            $query->where('received_by', $this->userId);
        }
        if ($this->eventId) {
            $query->whereHas('salesOrderItem.salesOrder', function ($query) {
                $query->where('event_id', $this->eventId);
            });
        }
        if ($this->categoryId) {
            $query->whereHas('product', function ($query) {
                $query->where('category_id', $this->categoryId);
            });
        }
        if ($this->brandId) {
            $query->whereHas('product', function ($query) {
                $query->where('brand_id', $this->brandId);
            });
        }

        $sortMap = [
            'event' => 'pulling_stock_label',
            'customer_name' => 'pulling_stock_label',
            'phone' => 'pulling_stock_label',
            'upc' => 'product_upc',
            'category' => 'product_id',
            'brand' => 'product_id',
            'description' => 'product_id',
            'color' => 'product_id',
            'size' => 'product_id',
            'qty' => 'pulling_qty',
            'order_number' => 'sales_order_id',
            'order_date' => 'received_at',
            'pulling_stock_label' => 'pulling_stock_label',
            'pulled_by' => 'received_by',
            'received_at' => 'received_at',
        ];

        $query->orderBy($sortMap[$this->sortBy] ?? 'received_at', $this->sortDirection);

        $this->filteredPullingStocks = $query->get();
        $this->totalItems = $this->filteredPullingStocks->sum('pulling_qty');
        // dd($this->filteredPullingStocks);
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }

        $this->filterPullingStocks();
    }

    public function updatedPullingStockDate()
    {
        $this->filterPullingStocks();
    }

    public function updatedUserId()
    {
        $this->filterPullingStocks();
    }

    public function updatedEventId()
    {
        $this->filterPullingStocks();
    }

    public function updatedCategoryId()
    {
        $this->filterPullingStocks();
    }

    public function updatedBrandId()
    {
        $this->filterPullingStocks();
    }
}
