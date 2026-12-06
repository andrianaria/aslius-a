<?php

namespace App\Http\Livewire;

use App\Exports\PaymentRefundReportExport;
use App\Models\Event;
use App\Models\PaymentType;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class PaymentRefundReport extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $startDate;

    public $endDate;

    public $search;

    public $eventId;

    public $paymentType;

    protected $report;

    public $grandTotalAmount;

    public function mount()
    {
        // Set default start date to the first day of the current month
        $this->startDate ??= Carbon::now()->subMonth()->startOfMonth()->toDateString();

        // Set default end date to today's date
        $this->endDate ??= Carbon::today()->toDateString();
    }

    public function render()
    {
        $this->report = $this->fetchReport();

        return view('livewire.payment-refund-report', [
            'report' => $this->report,
            'events' => Event::where('is_active', true)->orderBy('date', 'desc')->get(),
            'paymentTypes' => PaymentType::all(),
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

        $results = DB::table('payments')
            ->select(DB::raw('DATE_FORMAT(payment_date, "%d %M %Y") as transaction_date'), 'events.name as event_name', 'sales_order_number', 'customers.name as customer', 'amount as total_amount')
            ->addSelect(DB::raw('"payment" as payment_type'))
            ->join('sales_orders', 'payments.sales_order_id', '=', 'sales_orders.id')
            ->join('events', 'sales_orders.event_id', '=', 'events.id')
            ->join('customers', 'sales_orders.customer_id', '=', 'customers.id')
            ->whereBetween('payment_date', [$this->startDate, $this->endDate])
            ->when($eventId, function ($query) use ($eventId) {
                $query->where('events.id', $eventId); // Apply the customer_id filter
            })
            ->when($search, function ($query) use ($search) {
                if (strtolower($search) == 'payment' || strtolower($search) == 'refund') {
                    if (strtolower($search) == 'refund') {
                        $query->where('payments.id', '=', -1);
                    }
                } else {
                    $query->where('events.name', 'like', '%'.$search.'%')
                        ->orWhere('sales_order_number', 'like', '%'.$search.'%')
                        ->orWhere('customers.name', 'like', '%'.$search.'%');
                }
            })
            ->when($this->paymentType === 'refund', function ($query) {
                $query->where('payments.id', '=', -1); // Exclude payments when "refund" is selected
            })
            ->union(
                DB::table('sales_refunds')
                    ->select(
                        DB::raw('DATE_FORMAT(refunded_at, "%d %M %Y") as transaction_date'),
                        'events.name as event_name',
                        'sales_order_number',
                        'customers.name as customer',
                        DB::raw('-amount as total_amount')
                    )
                    ->addSelect(DB::raw('"refund" as payment_type'))
                    ->join('sales_orders', 'sales_refunds.sales_order_id', '=', 'sales_orders.id')
                    ->join('events', 'sales_orders.event_id', '=', 'events.id')
                    ->join('customers', 'sales_orders.customer_id', '=', 'customers.id')
                    ->whereBetween('refunded_at', [$this->startDate, $this->endDate])
                    ->when($eventId, function ($query) use ($eventId) {
                        $query->where('events.id', $eventId); // Apply the customer_id filter
                    })
                    ->when($this->paymentType === 'payment', function ($query) {
                        $query->where('sales_refunds.id', '=', -1); // Exclude payments when "payment" is selected
                    })
                    ->when($search, function ($query) use ($search) {

                        if (strtolower($search) == 'payment' || strtolower($search) == 'refund') {
                            if (strtolower($search) == 'payment') {
                                $query->where('sales_refunds.id', '=', -1);
                            }
                        } else {
                            $query->where('events.name', 'like', '%'.$search.'%')
                                ->orWhere('sales_order_number', 'like', '%'.$search.'%')
                                ->orWhere('customers.name', 'like', '%'.$search.'%');
                        }
                    })
            );

        $this->grandTotalAmount = $results->sum('total_amount');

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
        // dd($this->search);
        $response = Excel::download(new PaymentRefundReportExport($this->startDate, $this->endDate, $this->search, $this->eventId), 'payment_refund_report.xlsx');
        ob_end_clean();

        return $response;
    }
}
