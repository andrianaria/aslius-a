<?php

namespace App\Http\Livewire;

use App\Exports\ItemFulfilmentReportExport;
use App\Models\Customer;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class ItemFulfilmentReport extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $search;

    public $eventId;

    public $customerId;

    protected $report;

    public $customers;

    public $events;

    public function mount()
    {
        $this->customers = Customer::all();
        $this->events = Event::where('is_active', true)->orderBy('date', 'desc')->get();
    }

    public function render()
    {
        $this->report = $this->fetchReport();

        return view('livewire.item-fulfilment-report', [
            'report' => $this->report,
            'customers' => $this->customers,
            'events' => $this->events,
        ]);
    }

    public function updatedStartDate($value)
    {
        $this->report = $this->fetchReport();
    }

    public function updatedEndDate($value)
    {
        $this->report = $this->fetchReport();
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['startDate', 'endDate', 'customerId', 'search', 'eventId'])) {
            $this->resetPage();
        }
    }

    public function fetchReport()
    {
        $searchKeyword = $this->search;
        $results = DB::table('sales_order_items as soi')
            ->join('sales_orders as so', 'soi.sales_order_id', '=', 'so.id')
            ->join('events as e', 'so.event_id', '=', 'e.id')
            ->join('customers as c', 'so.customer_id', '=', 'c.id')
            ->join('products as p', 'soi.product_id', '=', 'p.id')
            ->join('categories as cat', 'p.category_id', '=', 'cat.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->leftJoin('stocks as s', function ($join) {
                $join->on('p.id', '=', 's.product_id')
                    ->where('s.warehouse_id', 1);
            })
            ->select(
                'e.name as event_name',
                'so.sales_order_number',
                'c.name as customer_name',
                'cat.name as category_name',
                'b.name as brand_name',
                'p.name as product_name',
                'p.upc',
                'p.size',
                'p.color',
                DB::raw('SUM(soi.quantity - soi.stock_fulfilled) as stock_not_fulfilled'),
                // DB::raw('COALESCE(s.stock_in_transit, 0) as stock_in_transit'),
                // DB::raw('GREATEST(SUM(soi.quantity - soi.stock_fulfilled) - COALESCE(s.stock_in_transit, 0), 0) as stock_need_to_purchase')
            )
            ->whereRaw('(soi.quantity - soi.stock_fulfilled) > 0');

        if (! empty($searchKeyword)) {
            $results = $results->where(function ($query) use ($searchKeyword) {
                $query->where('p.name', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('cat.name', 'like', '%'.$searchKeyword.'%')
                    ->orWhere('b.name', 'like', '%'.$searchKeyword.'%');
            });
        }

        if ($this->eventId) {
            $results->where('so.event_id', $this->eventId);
        }

        if ($this->customerId) {
            $results->where('c.id', $this->customerId);
        }

        $results = $results->groupBy('e.name', 'so.sales_order_number', 'c.name', 'p.id', 'cat.name', 'b.name', 'p.upc', 'p.name', 'p.size', 'p.color');

        return $results->paginate(config('settings.pagination'));
    }

    public function download()
    {
        $timestamp = now()->format('Ymd_His');
        $response = Excel::download(new ItemFulfilmentReportExport($this->eventId, $this->customerId, $this->search), 'item_fulfilment_report_'.$timestamp.'.xlsx');
        ob_end_clean();

        return $response;
    }
}
