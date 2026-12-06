<?php

namespace App\Http\Livewire;

use App\Exports\SalesReportByBrandExport;
use App\Exports\SalesReportByCategoryBrandExport;
use App\Exports\SalesReportByCityExport;
use App\Exports\SalesReportByEventExport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class SalesReport extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $startDate;

    public $endDate;

    public $search;

    public $productId;

    public $reportType = '1';

    protected $report;

    public $grandTotalQty = 0;

    public $grandTotalAmount = 0;

    // Load these once
    public $products;

    public function mount()
    {
        // Set default start date to the first day of the current month
        $this->startDate ??= Carbon::now()->startOfMonth()->toDateString();

        // Set default end date to today's date
        $this->endDate ??= Carbon::today()->toDateString();

        $this->applyFilter();
    }

    public function render()
    {
        return view('livewire.sales-report', [
            'report' => $this->report,
            // 'products' => $this->products,
        ]);
    }

    public function applyFilter()
    {
        $this->grandTotalQty = 0;
        $this->grandTotalAmount = 0;

        if ($this->reportType == '1') {
            $this->report = $this->fetchReport();
        } elseif ($this->reportType == '2') {
            $this->report = $this->fetchReportByBrand();
        } elseif ($this->reportType == '3') {
            $this->report = $this->fetchReportByCategoryBrand();
        } elseif ($this->reportType == '4') {
            $this->report = $this->fetchReportByCity();
        }
    }

    public function fetchReport()
    {
        // Base query with eager loading to reduce the number of queries
        $query = DB::table('sales_order_items as s')
            ->join('products as p', 's.product_id', '=', 'p.id')
            ->join('categories as cat', 'p.category_id', '=', 'cat.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->join('sales_orders as so', function ($join) {
                $join->on('s.sales_order_id', '=', 'so.id')
                    ->where('so.is_canceled', false);
            })
            ->join('events as e', 'so.event_id', '=', 'e.id')
            ->select(
                'e.name as event',
                'cat.name as category',
                'b.name as brand',
                'p.upc',
                'p.name',
                'p.color',
                'p.size',
                DB::raw('SUM(s.quantity) as total_qty'),
                DB::raw('SUM(s.total_amount) as total_gross')
            )
            ->where('s.is_canceled', false)
            ->groupBy('e.name', 'cat.name', 'b.name', 'p.upc', 'p.name', 'p.color', 'p.size')
            ->orderBy('total_qty', 'desc');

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
                    ->orWhere('e.name', 'like', '%'.$searchKeyword.'%');
            });
        }

        $events = $query->get()->groupBy('event')->map(function ($items, $eventName) {
            $totalQty = $items->sum('total_qty');
            $totalGross = $items->sum('total_gross');

            return [
                'name' => $eventName,
                'total_qty' => $totalQty,
                'total_gross' => $totalGross,
                'products' => $items,
            ];
        });

        // Calculate grand totals
        $this->grandTotalQty = $events->flatten()->sum('total_qty');
        $this->grandTotalAmount = $events->flatten()->sum('total_gross');

        return $events;
    }

    public function fetchReportByBrand()
    {
        // Base query with eager loading to reduce the number of queries
        $query = DB::table('sales_order_items as s')
            ->join('products as p', 's.product_id', '=', 'p.id')
            ->join('categories as cat', 'p.category_id', '=', 'cat.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->join('sales_orders as so', function ($join) {
                $join->on('s.sales_order_id', '=', 'so.id')
                    ->where('so.is_canceled', false);
            })
            ->select(
                'cat.name as category',
                'b.name as brand',
                'p.upc',
                'p.name',
                'p.color',
                'p.size',
                DB::raw('SUM(s.quantity) as total_qty'),
                DB::raw('SUM(s.total_amount) as total_gross')
            )
            ->where('s.is_canceled', false)
            ->groupBy('cat.name', 'b.name', 'p.upc', 'p.name', 'p.color', 'p.size')
            ->orderBy('total_qty', 'desc');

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
                    ->orWhere('b.name', 'like', '%'.$searchKeyword.'%');
            });
        }

        $brands = $query->get()->groupBy('brand')->map(function ($items, $eventName) {
            $totalQty = $items->sum('total_qty');
            $totalGross = $items->sum('total_gross');

            return [
                'name' => $eventName,
                'total_qty' => $totalQty,
                'total_gross' => $totalGross,
                'products' => $items,
            ];
        });

        // Calculate grand totals
        $this->grandTotalQty = $brands->flatten()->sum('total_qty');
        $this->grandTotalAmount = $brands->flatten()->sum('total_gross');

        return $brands;
    }

    public function fetchReportByCategoryBrand()
    {
        // Base query with eager loading to reduce the number of queries
        $query = DB::table('sales_order_items as s')
            ->join('products as p', 's.product_id', '=', 'p.id')
            ->join('categories as cat', 'p.category_id', '=', 'cat.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->join('sales_orders as so', function ($join) {
                $join->on('s.sales_order_id', '=', 'so.id')
                    ->where('so.is_canceled', false);
            })
            ->select(
                'cat.name as category',
                'b.name as brand',
                DB::raw('SUM(s.quantity) as total_qty'),
                DB::raw('SUM(s.total_amount) as total_gross')
            )
            ->where('s.is_canceled', false)
            ->groupBy('cat.name', 'b.name')
            ->orderBy('total_qty', 'desc');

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
                    ->orWhere('b.name', 'like', '%'.$searchKeyword.'%');
            });
        }

        $brands = $query->get()->groupBy('category')->map(function ($items, $catName) {
            $totalQty = $items->sum('total_qty');
            $totalGross = $items->sum('total_gross');

            return [
                'name' => $catName,
                'total_qty' => $totalQty,
                'total_gross' => $totalGross,
                'products' => $items,
            ];
        });

        // Calculate grand totals
        $this->grandTotalQty = $brands->flatten()->sum('total_qty');
        $this->grandTotalAmount = $brands->flatten()->sum('total_gross');

        return $brands;
    }

    public function fetchReportByCity()
    {
        // Base query with eager loading to reduce the number of queries
        $query = DB::table('sales_order_items as s')
            ->join('products as p', 's.product_id', '=', 'p.id')
            ->join('sales_orders as so', function ($join) {
                $join->on('s.sales_order_id', '=', 'so.id')
                    ->where('so.is_canceled', false);
            })
            ->join('customers as c', 'c.id', '=', 'so.customer_id')
            ->select(
                DB::raw('COALESCE(c.city, \'No City\') as city'),
                DB::raw('SUM(s.quantity) as total_qty'),
                DB::raw('SUM(s.total_amount) as total_gross')
            )
            ->where('s.is_canceled', false)
            ->groupBy('c.city')
            ->orderBy('total_gross', 'desc');

        if ($this->startDate) {
            $query->where('so.order_date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('so.order_date', '<=', $this->endDate);
        }

        if ($this->search) {
            $searchKeyword = $this->search;
            $query->where(function ($query) use ($searchKeyword) {
                $query->where('c.city', 'like', '%'.$searchKeyword.'%');
            });
        }

        $brands = $query->get();

        // Calculate grand totals
        $this->grandTotalQty = $brands->flatten()->sum('total_qty');
        $this->grandTotalAmount = $brands->flatten()->sum('total_gross');

        return $brands;
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['startDate', 'endDate', 'search'])) {
            $this->resetPage();
        }
    }

    public function download()
    {
        $timestamp = now()->format('Ymd_His');

        if ($this->reportType == '1') {
            $response = Excel::download(new SalesReportByEventExport($this->startDate, $this->endDate, $this->search), 'SalesReportByEvent_'.$timestamp.'.xlsx');
        } elseif ($this->reportType == '2') {
            $response = Excel::download(new SalesReportByBrandExport($this->startDate, $this->endDate, $this->search), 'SalesReportByBrand_'.$timestamp.'.xlsx');
        } elseif ($this->reportType == '3') {
            $response = Excel::download(new SalesReportByCategoryBrandExport($this->startDate, $this->endDate, $this->search), 'SalesReportByCategoryBrand_'.$timestamp.'.xlsx');
        } else {
            $response = Excel::download(new SalesReportByCityExport($this->startDate, $this->endDate, $this->search), 'SalesReportByCity_'.$timestamp.'.xlsx');
        }

        ob_end_clean();

        $this->applyFilter();

        return $response;
    }
}
