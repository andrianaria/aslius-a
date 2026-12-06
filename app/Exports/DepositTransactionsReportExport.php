<?php

namespace App\Exports;

use App\Models\Customer;
use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class DepositTransactionsReportExport implements FromCollection
{
    protected $startDate;
    protected $endDate;
    protected $search;
    protected $eventId;
    protected $customerId;
    protected $paymentType;

    function __construct($startDate, $endDate, $search, $eventId, $customerId, $paymentType)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
        $this->eventId = $eventId;
        $this->customerId = $customerId;
        $this->paymentType = $paymentType;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $search = $this->search;
        $eventId = $this->eventId;
        $customerId = $this->customerId;
        $paymentType = $this->paymentType;

        $grandTotalAmount = 0;
        $transactions = DB::table('deposit_transactions')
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
                $query->where('customers.name', 'like', '%' . $search . '%')
                    ->orWhere('sales_orders.sales_order_number', 'like', '%' . $search . '%')
                    ->orWhere('events.name', 'like', '%' . $search . '%')
                    ->orWhere('deposit_transactions.description', 'like', '%' . $search . '%');
            })
            ->orderBy('deposit_transactions.created_at', 'desc')
            ->get();

        $results = [];

        if ($this->startDate || $this->endDate) {
            $results[] = [
                '1' => '',
                '2' => 'Start Date',
                '3' => ':',
                '4' => \Carbon\Carbon::parse($this->startDate)->format('d M y'),
                '5' => '',
                '6' => '',
            ];
            $results[] = [
                '1' => '',
                '2' => 'End Date',
                '3' => ':',
                '4' => \Carbon\Carbon::parse($this->endDate)->format('d M y'),
                '5' => '',
                '6' => '',
            ];
            $results[] = [
                '1' => '',
                '2' => 'Keyword Search',
                '3' => ':',
                '4' => $search ? $search : '-',
                '5' => '',
                '6' => '',
            ];
            $results[] = [
                '1' => '',
                '2' => 'Event',
                '3' => ':',
                '4' => $eventId ? Event::find($eventId)?->name : '-',
                '5' => '',
                '6' => '',
            ];
            $results[] = [
                '1' => '',
                '2' => 'Customer',
                '3' => ':',
                '4' => $customerId ? Customer::find($customerId)?->name : '-',
                '5' => '',
                '6' => '',
            ];
            $results[] = [
                '1' => '',
                '2' => 'Payment Type',
                '3' => ':',
                '4' => strtoupper($this->paymentType ?? '-'),
                '5' => '',
                '6' => '',
            ];
            $results[] = $this->createEmptyLine();
        }

        $results[] = [
            'paymentDate' => 'Date',
            'customer' => 'Customer',
            'event' => 'Event',
            'salesOrderNumber' => 'Sales Order No.',
            'depositType' => 'Deposit Type',
            'depositSource' => 'Deposit Source',
            'amount' => 'Deposit Amount',
            'description' => 'Description',
            'updatedBy' => 'Updated By',
        ];

        foreach ($transactions as $transaction) {
            $amount = $transaction->deposit_type === 'out' ? -$transaction->total_amount : $transaction->total_amount;

            $results[] = [
                'paymentDate' => $transaction->transaction_date,
                'customer' => strtoupper($transaction->customer),
                'event' => strtoupper($transaction->event_name),
                'salesOrderNumber' => $transaction->sales_order_number,
                'deposit_type' => strtoupper($transaction->deposit_type),
                'source' => strtoupper($transaction->source),
                'amount' => $amount,
                'description' => $transaction->description,
                'updatedBy' => $transaction->created_updated_by,
            ];

            $grandTotalAmount += $amount;
        }

        $results[] = [
            '1' => '',
            '2' => '',
            '3' => '',
            '4' => '',
            '5' => '',
            '6' => 'Grand Total :',
            '7' => $grandTotalAmount,
        ];

        return new Collection($results);
    }

    private function createEmptyLine()
    {
        return [
            '' => '',
            '' => '',
            '' => '',
            '' => '',
            '' => '',
            '' => '',
            '' => '',
            '' => '',
        ];
    }
}
