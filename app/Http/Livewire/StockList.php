<?php

namespace App\Http\Livewire;

// app/Http/Livewire/StockList.php

use App\Exports\StockListExport;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class StockList extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $search = '';

    public $sortBy = 'product_id';

    public $sortDirection = 'desc';

    public $categoryId = '';

    public $brandId = '';

    public $hideZeroStock = false;

    public $categories;

    public $brands;

    public $totalUsStock = 0;

    public $totalJktStock = 0;

    protected $stocks;

    protected $listeners = ['refreshStocks' => 'getData'];

    public function mount()
    {
        $this->categories = Category::orderBy('name')->get();
        $this->brands = Brand::orderBy('name')->get();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $this->getData();

        return view('livewire.stock-list', [
            'stocks' => $this->stocks,
        ]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedCategoryId()
    {
        $this->resetPage();
    }

    public function updatedBrandId()
    {
        $this->resetPage();
    }

    public function updatedHideZeroStock()
    {
        $this->resetPage();
    }

    public function getData()
    {
        $query = Stock::query()
            ->leftJoin('products', 'stocks.product_id', '=', 'products.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.is_active', true);

        $query = $this->applyFilters($query);

        $totalsQuery = clone $query;

        $totals = $totalsQuery->selectRaw('
            COALESCE(SUM(CASE WHEN stocks.warehouse_id = 1 THEN stocks.stock_in_hand ELSE 0 END), 0) AS total_us_stock,
            COALESCE(SUM(CASE WHEN stocks.warehouse_id = 2 THEN stocks.stock_in_hand ELSE 0 END), 0) AS total_jkt_stock
        ')->first();

        $this->totalUsStock = $totals->total_us_stock ?? 0;
        $this->totalJktStock = $totals->total_jkt_stock ?? 0;

        $query->select(
            'stocks.product_id',
            DB::raw('MIN(stocks.id) AS id'),
            'products.upc',
            'products.name',
            'products.color',
            'products.size',
            'brands.name AS brand_name',
            'categories.name AS category_name',
            DB::raw('SUM(CASE WHEN warehouse_id = 1 THEN stock_in_hand ELSE 0 END) AS us_stock'),
            DB::raw('SUM(CASE WHEN warehouse_id = 2 THEN stock_in_hand ELSE 0 END) AS jkt_stock'),
            DB::raw('SUM(CASE WHEN warehouse_id = 1 THEN stock_in_transit ELSE 0 END) AS stock_in_transit')
        );

        $sortMap = [
            'product_id' => 'stocks.product_id',
            'upc' => 'products.upc',
            'category_name' => 'category_name',
            'brand_name' => 'brand_name',
            'name' => 'products.name',
            'color' => 'products.color',
            'size' => 'products.size',
            'us_stock' => 'us_stock',
            'jkt_stock' => 'jkt_stock',
            'stock_in_transit' => 'stock_in_transit',
        ];

        $sortColumn = $sortMap[$this->sortBy] ?? 'stocks.product_id';

        $this->stocks = $query->groupBy('stocks.product_id', 'products.upc', 'products.name', 'products.color', 'products.size', 'brands.name', 'categories.name')
            ->when($this->hideZeroStock, function ($query) {
                $query->havingRaw('SUM(CASE WHEN stocks.warehouse_id = 1 THEN stocks.stock_in_hand ELSE 0 END) > 0
                    OR SUM(CASE WHEN stocks.warehouse_id = 2 THEN stocks.stock_in_hand ELSE 0 END) > 0');
            })
            ->orderBy($sortColumn, $this->sortDirection)
            ->paginate(config('settings.pagination'));
    }

    public function download()
    {
        $timestamp = now()->format('Ymd_His');
        $response = Excel::download(
            new StockListExport(
                $this->search,
                $this->categoryId,
                $this->brandId,
                $this->hideZeroStock,
                $this->sortBy,
                $this->sortDirection,
            ),
            'stock_list_'.$timestamp.'.xlsx'
        );

        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        return $response;
    }

    private function applyFilters($query)
    {
        if ($this->search) {
            $query->where(function ($subQuery) {
                $subQuery->where('products.name', 'like', '%'.$this->search.'%')
                    ->orWhere('products.upc', 'like', '%'.$this->search.'%')
                    ->orWhere('brands.name', 'like', '%'.$this->search.'%')
                    ->orWhere('categories.name', 'like', '%'.$this->search.'%')
                    ->orWhere('products.color', 'like', '%'.$this->search.'%')
                    ->orWhere('products.size', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->categoryId) {
            $query->where('products.category_id', $this->categoryId);
        }

        if ($this->brandId) {
            $query->where('products.brand_id', $this->brandId);
        }

        return $query;
    }
}
