<?php

namespace App\Http\Livewire;

use App\Models\PackingLabelItem;
use Livewire\Component;
use App\Models\PurchaseOrderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CogsInput extends Component
{
    public $search = '';
    public $date_filter;
    public $show_all = false;
    public $items = [];
    public $receipt_no = [];
    public $buying_price = [];
    public $buying_tax = [];
    public $buying_total = [];
    public $custom_tax_percentage;
    public $grandTotal;

    public function mount()
    {
        $this->loadItems(true);
    }

    public function loadItems($initialize = false)
    {
        $this->grandTotal = 0;
        $query = PurchaseOrderItem::query()
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->join('products', 'purchase_order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->select('purchase_order_items.*', 'purchase_orders.received_at');

        if (!$this->show_all) {
            $query->where(function ($query) {
                $query->whereNull('purchase_order_items.buying_price')
                    ->orWhere('purchase_order_items.buying_price', 0)
                    ->orWhereNull('purchase_order_items.buying_tax')
                    ->orWhereNull('purchase_order_items.buying_total');
            });
        }

        if ($this->date_filter) {
            $query->whereDate('purchase_orders.received_at', Carbon::parse($this->date_filter));
        }

        if ($this->search) {
            $query->where(function ($query) {
                $query->where('purchase_order_items.receipt_no', 'like', '%' . $this->search . '%')
                    ->orWhere('products.name', 'like', '%' . $this->search . '%')
                    ->orWhere('categories.name', 'like', '%' . $this->search . '%')
                    ->orWhere('brands.name', 'like', '%' . $this->search . '%');
            });
        }

        $this->items = $query->get();
        // if ($initialize) {
        foreach ($this->items as $index => $item) {
            $this->receipt_no[$index] = $item->receipt_no;
            $this->buying_price[$index] = $item->buying_price;
            $this->buying_tax[$index] = $item->buying_tax;
            $this->buying_total[$index] = $item->buying_total;
            $this->grandTotal += $item->buying_total;
        }
    }

    public function updated($propertyName)
    {
        if ($propertyName == 'date_filter' || $propertyName == 'show_all' || $propertyName == 'search') {
            $this->loadItems();
        }
    }

    public function saveCogs($index)
    {
        //  dd($index);
        if ($index >= 0) {
            $item = $this->items[$index];
            $item->receipt_no = $this->receipt_no[$index] ?? $item->receipt_no;
            $item->buying_price = $this->buying_price[$index] ?? $item->buying_price;
            $item->buying_tax = $this->buying_tax[$index] ?? $item->buying_tax;
            $item->buying_total = $item->buying_price + $item->buying_tax;
            $item->save();
            // Reload items to update form inputs
            // $this->loadItems();

            // Update the corresponding PackingLabelItem
            $packingLabelItem = PackingLabelItem::where('purchase_order_item_id', $item->id)->first();
            if ($packingLabelItem) {
                $packingLabelItem->subtotal_cogs = $item->buying_price;
                $packingLabelItem->total_tax = $item->buying_tax;
                $packingLabelItem->total_cogs = $item->buying_total;
                $packingLabelItem->save();
            }
        }
    }

    public function render()
    {
        return view('livewire.cogs-input');
    }

    public function updateBuyingPrice($index)
    {
        $this->saveCogs($index);
        $this->calculateBuyingTotal($index);
    }

    public function updateBuyingTax($index)
    {
        $this->saveCogs($index);
        $this->calculateBuyingTotal($index);
    }

    public function updateTaxByPercentage()
    {
        // Ensure custom_tax_percentage is set and is numeric
        if (!is_numeric($this->custom_tax_percentage)) {
            return;
        }

        foreach ($this->items as $index => $item) {
            $buyingPrice = $this->buying_price[$index] ?? 0;
            $customTax = $buyingPrice * ($this->custom_tax_percentage / 100);
            $this->buying_tax[$index] = $customTax;
            $this->calculateBuyingTotal($index);

            // Save updated data
            $item->buying_price = $this->buying_price[$index];
            $item->buying_tax = $this->buying_tax[$index];
            $item->buying_total = $this->buying_total[$index];
            $item->save();
        }

        // Reset custom_tax_percentage after update
        $this->custom_tax_percentage = null;
    }

    private function calculateBuyingTotal($index)
    {
        $price = $this->buying_price[$index] ?? 0;
        $tax = $this->buying_tax[$index] ?? 0;
        $this->buying_total[$index] = $price + $tax;
    }
}
