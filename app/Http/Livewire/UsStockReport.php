<?php

namespace App\Http\Livewire;

use App\Exports\UsStockReportExport;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class UsStockReport extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    protected $report;

    public $search = '';

    public function loadItems()
    {
        $searchKeyword = $this->search;

        // Build the query with joins and aggregates
        $query = DB::table('products as p')
            ->join('categories as cat', 'p.category_id', '=', 'cat.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->join('stocks as s', function ($join) {
                $join->on('p.id', '=', 's.product_id')
                    ->where('s.warehouse_id', 1);
            })
            ->leftJoin('purchase_order_items as poi', 'p.id', '=', 'poi.product_id')
            ->leftJoin('purchase_orders as po', 'poi.purchase_order_id', '=', 'po.id')
            ->select(
                'p.upc',
                'cat.name as category',
                'b.name as brand',
                'p.name',
                'p.color',
                'p.size',
                DB::raw('SUM(s.stock_in_hand) as stock_in_hand'),
                DB::raw('SUM(poi.buying_total / poi.quantity * LEAST(poi.quantity, s.stock_in_hand)) as total_cogs')
            )
            ->groupBy('p.upc', 'cat.name', 'b.name', 'p.name', 'p.color', 'p.size')
            ->orderBy('p.upc', 'asc');

        if (! empty($searchKeyword)) {
            $query->where(function ($query) use ($searchKeyword) {
                $query->where('p.name', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('cat.name', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('b.name', 'like', '%'.$searchKeyword.'%');
            });
        }

        $this->report = $query->paginate(config('settings.pagination'));
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $this->loadItems();

        return view('livewire.us-stock-report', ['report' => $this->report]);
    }

    public function download()
    {
        $response = Excel::download(new UsStockReportExport($this->search), 'us_stock_report.xlsx');
        ob_end_clean();

        return $response;
    }
}
