<?php

namespace App\Http\Livewire;

use App\Exports\ProfitLossReportExport;
use App\Models\SalesOrder;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class ProfitLossReport extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $dateFilter = 'this_week';

    public $startDate;

    public $endDate;

    protected $report;

    public $grandTotalSales = 0;

    public $grandTotalCogs = 0;

    public $grandTotalProfit = 0;

    public function mount()
    {
        if (! $this->startDate || ! $this->endDate) {
            $this->setDefaultDates();
        }
    }

    public function updatedDateFilter($value)
    {
        if ($value !== 'custom_period') {
            $this->setDefaultDates();
        }
        $this->report = $this->fetchReport();
    }

    public function updatedStartDate()
    {
        $this->report = $this->fetchReport();
    }

    public function updatedEndDate()
    {
        $this->report = $this->fetchReport();
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['startDate', 'endDate', 'dateFilter'])) {
            $this->resetPage();
        }
    }

    public function setDefaultDates()
    {
        switch ($this->dateFilter) {
            case 'today':
                $this->startDate = Carbon::today()->toDateString();
                $this->endDate = Carbon::today()->toDateString();
                break;
            case 'this_week':
                $this->startDate = Carbon::now()->startOfWeek()->toDateString();
                $this->endDate = Carbon::now()->endOfWeek()->toDateString();
                break;
            case 'this_month':
                $this->startDate = Carbon::now()->startOfMonth()->toDateString();
                $this->endDate = Carbon::now()->endOfMonth()->toDateString();
                break;
            case 'last_month':
                $this->startDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
                $this->endDate = Carbon::now()->subMonth()->endOfMonth()->toDateString();
                break;
            case 'custom_period':
                break;
        }
    }

    public function fetchReport()
    {
        $results = SalesOrder::with([
            'customer',
            'event',
            'salesOrderItems',
            'salesOrderItems.salesOrderItemPullStocks',
            'salesOrderItems.salesOrderItemPullStocks.packingLabelItem',
        ])
            ->where('is_canceled', false);

        if ($this->startDate && $this->endDate) {
            $results->whereBetween('order_date', [$this->startDate, $this->endDate]);
        }

        $salesOrders = $results->get();

        $this->grandTotalSales = $salesOrders->sum('total_amount');
        $this->grandTotalCogs = $salesOrders->sum(function ($order) {
            return $order->salesOrderItems->sum(function ($item) {
                return $item->salesOrderItemPullStocks->sum(function ($pullStock) {
                    return $pullStock->packingLabelItem->total_cogs_in_idr ?? 0;
                }) ?? 0;
            }) ?? 0;
        });

        $this->grandTotalProfit = $this->grandTotalSales - $this->grandTotalCogs;

        return $results->paginate(config('settings.pagination'));
    }

    public function render()
    {
        $this->report = $this->fetchReport();
        // dd($this->report);

        return view('livewire.profit-loss-report', [
            'report' => $this->report,
        ]);
    }

    public function download()
    {
        $response = Excel::download(new ProfitLossReportExport($this->startDate, $this->endDate), 'profit_loss_report.xlsx');
        ob_end_clean();

        return $response;
    }
}
