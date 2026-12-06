<?php

namespace App\Http\Livewire;

use App\Exports\DepositTransactionsReportExport;
use App\Models\Customer;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class DepositTransactionsReport extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $startDate;

    public $endDate;

    public $search;

    public $eventId;

    public $customerId;

    public $paymentType;

    protected $report;

    public $grandTotalAmount;

    public $customers;

    public $payments;

    public $events;

    public function mount()
    {
        // Set default start date to the first day of the current month
        $this->startDate ??= Carbon::now()->subMonth()->startOfMonth()->toDateString();

        // Set default end date to today's date
        $this->endDate ??= Carbon::today()->toDateString();

        $this->customers = Customer::all();
        $this->events = Event::where('is_active', true)->orderBy('date', 'desc')->get();
    }

    public function render()
    {
        $this->report = $this->fetchReport();

        return view('livewire.deposit-transactions-report', [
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

    public function fetchReport()
    {
        $search = $this->search;
        $eventId = $this->eventId;
        $customerId = $this->customerId;
        $paymentType = $this->paymentType;

        $results = DB::table('deposit_transactions')
            ->select(
                DB::raw('DATE_FORMAT(deposit_transactions.created_at, "%d %M %Y") as transaction_date'),
                'customers.name as customer',
                'events.name as event_name',
                'sales_orders.sales_order_number',
                'deposit_transactions.type as deposit_type',
                'deposit_transactions.source as source',
                'deposit_transactions.amount as total_amount',
                'deposit_transactions.description',
                DB::raw('updated_by_user.name as created_updated_by')
            )
            ->join('master_deposits', 'deposit_transactions.master_deposit_id', '=', 'master_deposits.id')
            ->join('customers', 'master_deposits.customer_id', '=', 'customers.id')
            ->leftJoin('sales_orders', 'deposit_transactions.sales_order_id', '=', 'sales_orders.id')
            ->leftJoin('events', 'sales_orders.event_id', '=', 'events.id')
            ->leftJoin('users as created_by_user', 'deposit_transactions.created_by', '=', 'created_by_user.id')
            ->leftJoin('users as updated_by_user', 'deposit_transactions.updated_by', '=', 'updated_by_user.id')
            ->when($paymentType, function ($query) use ($paymentType) {
                $query->where('deposit_transactions.type', $paymentType);
            })
            ->when($customerId, function ($query) use ($customerId) {
                $query->where('customers.id', $customerId);
            })
            ->whereBetween('deposit_transactions.created_at', [$this->startDate, $this->endDate])
            ->when($eventId, function ($query) use ($eventId) {
                $query->where('events.id', $eventId);
            })
            ->when($search, function ($query) use ($search) {
                $query->where('customers.name', 'like', '%'.$search.'%')
                    ->orWhere('sales_orders.sales_order_number', 'like', '%'.$search.'%')
                    ->orWhere('events.name', 'like', '%'.$search.'%')
                    ->orWhere('deposit_transactions.description', 'like', '%'.$search.'%');
            })
            ->orderBy('deposit_transactions.created_at', 'desc');

        $totalIn = $results->get()->where('deposit_type', 'in')->sum('total_amount');
        $totalOut = $results->get()->where('deposit_type', 'out')->sum('total_amount');

        $this->grandTotalAmount = $totalIn - $totalOut;

        return $results->paginate(config('settings.pagination'));
    }

    public function updated($propertyName)
    {
        $resettableProperties = [
            'startDate',
            'endDate',
            'customerId',
            'paymentType',
        ];

        if (in_array($propertyName, $resettableProperties)) {
            $this->resetPage();
        }
    }

    public function download()
    {
        $timestamp = now()->format('Ymd_His');
        $response = Excel::download(new DepositTransactionsReportExport($this->startDate, $this->endDate, $this->search, $this->eventId, $this->customerId, $this->paymentType), 'deposit_transactions_report'.$timestamp.'.xlsx');
        ob_end_clean();

        return $response;
    }
}
