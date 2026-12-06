<?php

namespace App\Http\Livewire;

use App\Models\PurchaseOrder;
use App\Models\Stock;
use App\Models\StockMovementLog;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseOrderList extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $name;

    public $date;

    public $merchant_id;

    public $isEditing = false;

    public $currentPage = 1;

    public $startDate;

    public $endDate;

    public $status;

    public $salesType;

    protected $orders;

    public $search = '';

    public $sortBy = 'id'; // Default sorting column

    public $sortDirection = 'desc'; // Default sorting direction

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function applyFilters()
    {
        $query = PurchaseOrder::withSum('purchaseOrderItems', 'quantity')
            ->where(function ($query) {
                $query->where('order_number', 'like', '%'.$this->search.'%');
            });
        // Apply date filters
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        // Apply status filter
        if ($this->status) {
            if ($this->status === 'published') {
                $query->where('is_published', true);
            } elseif ($this->status === 'draft') {
                $query->where('is_published', false);
            }
        }
        $this->orders = $query
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));
    }

    public function render()
    {
        $query = PurchaseOrder::withSum('purchaseOrderItems', 'quantity');
        // Apply date filters
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        // Apply status filter
        if ($this->status) {
            if ($this->status === 'paid') {
                $query->where('is_paid', true);
            } elseif ($this->status === 'unpaid') {
                $query->where('is_paid', false);
            }
        }

        $this->orders = $query->where(function ($q) {
            $q->where('order_number', 'like', '%'.$this->search.'%');
        })->orderBy($this->sortBy, $this->sortDirection)->paginate(config('settings.pagination'));

        return view('livewire.purchase-order-list', [
            'orders' => $this->orders,
        ]);
    }

    public function markAsPublished($orderId)
    {
        // Find the purchase order by its ID
        $order = PurchaseOrder::find($orderId);
        $items = $order->purchaseOrderItems;

        if ($order) {
            foreach ($items as $item) {
                //Add stock
                $remarks = 'Stock '.$item->product->name.' are added for '.$item['quantity'].' pcs from receiving list: '.$order->order_number;

                StockMovementLog::create([
                    'warehouse_id' => $order->warehouse_id,
                    'destination_warehouse_id' => $order->warehouse_id,
                    'product_id' => $item['product_id'], // Use the product ID for one of the items
                    'quantity' => $item['quantity'], // Calculate total quantity
                    'status' => 'in_stock',
                    'remarks' => $remarks,
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                ]);

                // Check if stock for this product in the warehouse exists
                $stock = Stock::where('warehouse_id', $order->warehouse_id)
                    ->where('product_id', $item['product_id'])
                    ->first();

                if ($stock) {
                    // Stock exists, update stock in hand
                    $stock->stock_in_hand += $item['quantity'];
                    $stock->save();
                } else {
                    // Stock doesn't exist, create a new stock record
                    Stock::create([
                        'warehouse_id' => $order->warehouse_id,
                        'product_id' => $item['product_id'],
                        'stock_in_hand' => $item['quantity'],
                        'created_by' => Auth::user()->id,
                        'updated_by' => Auth::user()->id,
                        // Add other stock fields as needed
                    ]);
                }
            }

            // Update the purchase order to mark it as paid
            $order->update([
                'is_paid' => true,
                'is_published' => true,
                'paid_at' => now(), // Set the paid_at timestamp to the current time
            ]);

            // Optionally, you can add a success message or any other action here
            session()->flash('success_message', 'US Receiving marked as published.');
        }
    }

    public function deletePurchaseOrder($orderId)
    {
        $order = PurchaseOrder::find($orderId);

        if ($order) {
            // Call the custom deleteWithItems method to delete the purchase order and its items
            $order->deleteWithItems();
        }

        session()->flash('success_message', 'This US Receiving list is deleted.');
    }
}
