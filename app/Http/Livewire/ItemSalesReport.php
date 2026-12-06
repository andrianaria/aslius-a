<?php

namespace App\Http\Livewire;

use App\Exports\SalesReportExport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class ItemSalesReport extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $startDate;

    public $endDate;

    public $search;

    public $brandId;

    public $productId;

    public $eventId;

    protected $report;

    public $grandTotalQty = 0;

    public $grandTotalAmount = 0;

    // Load these once
    public $brands;

    public $products;

    public $events;

    public function mount()
    {
        // Set default start date to the first day of the current month
        $this->startDate ??= Carbon::now()->startOfMonth()->toDateString();

        // Set default end date to today's date
        $this->endDate ??= Carbon::today()->toDateString();

        // Load data once
        $this->brands = DB::table('brands')->select('id', 'name')->get();
        $this->events = DB::table('events')->select('id', 'name')->get();

        $this->report = $this->fetchReport();
    }

    public function updatedEventId()
    {
        $this->report = $this->fetchReport();
    }

    public function updatedBrandId()
    {
        $this->report = $this->fetchReport();
    }

    public function render()
    {
        return view('livewire.item-sales-report', [
            'report' => $this->report,
            // 'customers' => $this->customers,
            'brands' => $this->brands,
            // 'products' => $this->products,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['startDate', 'endDate', 'brandId', 'search', 'eventId'])) {
            $this->resetPage();
        }
    }

    public function applyFilter()
    {
        $this->report = $this->fetchReport();
    }

    public function fetchReport()
    {
        $this->grandTotalQty = 0;
        $this->grandTotalAmount = 0;
        // Base query with eager loading to reduce the number of queries
        $query = DB::table('sales_order_items as s')
            ->where('s.is_canceled', false)
            ->join('products as p', 's.product_id', '=', 'p.id')
            ->join('categories as cat', 'p.category_id', '=', 'cat.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->join('sales_orders as so', function ($join) {
                $join->on('s.sales_order_id', '=', 'so.id')
                    ->where('so.is_canceled', false);
            })
            ->join('events as e', 'so.event_id', '=', 'e.id')
            ->join('customers as c', 'so.customer_id', '=', 'c.id')
            ->select(
                'e.name as event',
                'so.order_date',
                'so.sales_order_number',
                'c.name as customer_name',
                'cat.name as category',
                'b.name as brand',
                'p.upc',
                'p.name',
                'p.color',
                'p.size',
                's.quantity',
                's.total_amount',
                's.created_at'
            );

        if ($this->startDate) {
            $query->where('so.order_date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('so.order_date', '<=', $this->endDate);
        }

        if ($this->search) {
            $searchKeyword = $this->search;
            $query->where(function ($query) use ($searchKeyword) {
                $query->where('p.name', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('cat.name', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('b.name', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('so.sales_order_number', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('e.name', 'like', '%'.$searchKeyword.'%');
            });
        }

        if ($this->brandId) {
            $query->where('p.brand_id', $this->brandId);
        }

        if ($this->eventId) {
            $query->where('so.event_id', $this->eventId);
        }

        $this->grandTotalQty = $query->sum('s.quantity');
        $this->grandTotalAmount = $query->sum('s.total_amount');

        // return $query->get();
        return $query->paginate(config('settings.pagination'));
    }

    public function download()
    {
        $timestamp = now()->format('Ymd_His');
        $response = Excel::download(new SalesReportExport($this->startDate, $this->endDate, $this->search, $this->eventId, $this->brandId), 'sales_report_'.$timestamp.'.xlsx');
        ob_end_clean();

        return $response;
    }
}
