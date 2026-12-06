<?php

// app/Http/Livewire/StockMovementLogList.php

namespace App\Http\Livewire;

use App\Models\Product;
use App\Models\StockMovementLog;
use App\Models\Warehouse;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class StockMovementLogList extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $startDate;

    public $endDate;

    public $selectedProduct;

    public $search;

    protected $logs;

    public $sortBy = 'id';

    public $sortDirection = 'desc';

    public $warehouses;

    public $products;

    public function mount()
    {
        $this->warehouses = Warehouse::all();
        // $this->products = Product::where('is_active', true)->get();
        // Set default start date to the first day of the current month
        $this->startDate ??= Carbon::now()->startOfMonth()->toDateString();

        // Set default end date to today's date
        $this->endDate ??= Carbon::today()->toDateString();
    }

    public function render()
    {
        $this->logs = $this->fetchLogs();

        return view('livewire.stock-movement-log-list', [
            // 'warehouses' => $this->warehouses,
            // 'products' => $this->products,
            'logs' => $this->logs,
        ]);
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStartDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->resetPage();
    }

    public function updatedSelectedProduct()
    {
        $this->resetPage();
    }

    public function fetchLogs()
    {
        $query = StockMovementLog::query();

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        if ($this->selectedProduct) {
            $query->where('product_id', $this->selectedProduct);
        }

        if ($this->search) {
            $query->where(function ($subQuery) {
                $subQuery->whereHas('product', function ($productQuery) {
                    $productQuery->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('upc', 'like', '%'.$this->search.'%');
                })
                    ->orWhere('status', 'like', '%'.$this->search.'%')
                    ->orWhere('remarks', 'like', '%'.$this->search.'%');
            });
        }

        return $query->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));
    }
}
