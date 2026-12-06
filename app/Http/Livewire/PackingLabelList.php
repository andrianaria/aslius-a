<?php

namespace App\Http\Livewire;

// app/Http/Livewire/PackingLabelList.php

use App\Models\PackingLabel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class PackingLabelList extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $search = '';

    public $sortBy = 'id';

    public $sortDirection = 'desc';

    protected $packingLabels;

    public $startDate;

    public $endDate;

    public function mount()
    {
        // Set default date
        $this->startDate ??= now()->firstOfMonth()->subMonths(3)->format('Y-m-d');
        $this->endDate ??= now()->endOfMonth()->format('Y-m-d');

        $this->getData();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->getData();
    }

    public function render()
    {
        return view('livewire.packing-label-list', [
            'packingLabels' => $this->packingLabels,
        ]);
    }

    public function getData()
    {
        $query = PackingLabel::query()->where('total_box', '>', 0);

        if (! $this->startDate) {
            $this->startDate = now()->firstOfMonth()->format('Y-m-d');
            $this->endDate = now()->endOfMonth()->format('Y-m-d');
        }
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        // Add your filters and search logic similar to SalesOrderList.php
        if ($this->search) {
            $query
                ->where('packing_label_number', 'like', '%'.$this->search.'%')
                ->orWhere('shipping_tracking_number', 'like', '%'.$this->search.'%')
                ->orWhere('logistics_name', 'like', '%'.$this->search.'%');
        }
        //Include aggregations
        // $query->withCount(['packingLabelItems as box_count' => function ($query) {
        //     $query->select(DB::raw('COUNT(DISTINCT box)'));
        // }])
        $query->withSum('packingLabelItems', 'quantity');

        // Ordering and pagination
        $this->packingLabels = $query->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));
    }

    public function printLabel($packingLabelId)
    {
        // Get the sales order by its ID
        $packingLabel = PackingLabel::find($packingLabelId);
        $packingLabelNumber = $packingLabel->packing_label_number;
        $items = [];

        // Initialize grand total variables
        $grandTotalQuantity = 0;
        $grandTotalPurchasePrice = 0;

        foreach ($packingLabel->packingLabelItems as $item) {
            $product = $item->product; // Assuming you have a product relationship on the SalesOrderItem model
            $itemName = $product->name;
            $itemColor = $product->color;
            $itemSize = $product->size;
            $quantity = $item->quantity;
            $purchasePrice = $product->purchase_price;

            $items[] = [
                'upc' => $item->product_upc,
                'box' => $item->box,
                'category' => $product->category->name,
                'brand' => $product->brand->name,
                'name' => $product->name,
                'color' => $product->color,
                'size' => $product->size,
                'quantity' => $quantity,
                'purchase_price' => $purchasePrice,
            ];

            // Update grand totals
            $grandTotalQuantity += $quantity;
            $grandTotalPurchasePrice += $purchasePrice * $quantity;
        }

        // You can create a view for the label or format the data as needed
        $labelView = view('packing-label.label', compact('packingLabelNumber', 'items', 'grandTotalQuantity', 'grandTotalPurchasePrice'));

        // Print or display the label (you can define how to handle this)
        // For example, you can return the label view as a response
        return $labelView;
    }

    // Add updated hooks for search, startDate, and endDate
    public function updatedSearch()
    {
        $this->getData();
    }

    public function updatedStartDate()
    {
        $this->getData();
    }

    public function updatedEndDate()
    {
        $this->getData();
    }
}
