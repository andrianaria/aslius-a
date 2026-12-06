<?php

namespace App\Http\Livewire;

use App\Exports\OutstandingItemReportExport;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class OutstandingItemReport extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $search;

    public $eventId;

    protected $report;

    public $customers;

    public $events;

    public function mount()
    {
        $this->events = Event::where('is_active', true)->orderBy('date', 'desc')->get();
    }

    public function render()
    {
        $this->report = $this->fetchReport();

        return view('livewire.outstanding-item-report', [
            'report' => $this->report,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'eventId'])) {
            $this->resetPage();
        }
    }

    public function fetchReport()
    {
        $searchKeyword = $this->search;
        $results = DB::table('sales_order_items as soi')
            ->join('sales_orders as so', 'soi.sales_order_id', '=', 'so.id')
            ->join('events as e', 'so.event_id', '=', 'e.id')
            ->join('products as p', 'soi.product_id', '=', 'p.id')
            ->join('categories as cat', 'p.category_id', '=', 'cat.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->leftJoin('stocks as s', function ($join) {
                $join->on('p.id', '=', 's.product_id')
                    ->where('s.warehouse_id', 1);
            })
            // 👇 Subquery joins purchase_order_items + purchase_orders and filters by PO.order_date > SO.order_date
            ->leftJoin(DB::raw('
            (
                SELECT
                    poi.product_id,
                    so_inner.event_id,
                    SUM(poi.quantity) as qty_purchased
                FROM purchase_order_items poi
                JOIN purchase_orders po ON po.id = poi.purchase_order_id
                JOIN sales_order_items soi_inner ON soi_inner.product_id = poi.product_id
                JOIN sales_orders so_inner ON so_inner.id = soi_inner.sales_order_id
                WHERE po.created_at > so_inner.order_date
                GROUP BY poi.product_id, so_inner.event_id
            ) as poi_summary
        '), function ($join) {
                $join->on('soi.product_id', '=', 'poi_summary.product_id')
                    ->on('so.event_id', '=', 'poi_summary.event_id'); // 👈 ensure same event
            })
            ->select(
                'e.name as event_name',
                'cat.name as category_name',
                'b.name as brand_name',
                'p.name as product_name',
                'p.upc',
                'p.size',
                'p.color',
                DB::raw('SUM(soi.quantity) as quantity'),
                DB::raw('SUM(soi.quantity - soi.stock_fulfilled) as stock_not_fulfilled'),
                DB::raw('COALESCE(SUM(poi_summary.qty_purchased), 0) as qty_already_purchased'),
                DB::raw('GREATEST(SUM(soi.quantity - soi.stock_fulfilled) - COALESCE(SUM(poi_summary.qty_purchased), 0), 0) as stock_need_to_purchase')

            )
            ->whereRaw('(soi.quantity - soi.stock_fulfilled) > 0')
            ->havingRaw('stock_need_to_purchase > 0'); // only show what's really still needed

        if (! empty($searchKeyword)) {
            $results = $results->where(function ($query) use ($searchKeyword) {
                $query->where('p.name', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('p.upc', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('cat.name', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('b.name', 'like', '%'.$searchKeyword.'%');
            });
        }

        if ($this->eventId) {
            $results->where('so.event_id', $this->eventId);
        }

        $results = $results->groupBy('e.name', 'p.id', 'cat.name', 'b.name', 'p.upc', 'p.name', 'p.size', 'p.color');

        return $results->paginate(config('settings.pagination'));
    }

    public function download()
    {
        $timestamp = now()->format('Ymd_His');
        $response = Excel::download(new OutstandingItemReportExport($this->eventId, $this->search), 'outstanding_report_'.$timestamp.'.xlsx');
        ob_end_clean();

        return $response;
    }
}
