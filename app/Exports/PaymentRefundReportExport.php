<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class PaymentRefundReportExport implements FromCollection
{
    protected $startDate;
    protected $endDate;
    protected $search;
    protected $eventId;

    function __construct($startDate, $endDate, $search, $eventId)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
        $this->eventId = $eventId;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $search = $this->search;
        $eventId = $this->eventId;

        $grandTotalAmount = 0;
        $payments = DB::table('payments')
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
                    $query->where('events.name', 'like', '%' . $search . '%')
                        ->orWhere('sales_order_number', 'like', '%' . $search . '%')
                        ->orWhere('customers.name', 'like', '%' . $search . '%');
                }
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
                    ->when($search, function ($query) use ($search) {

                        if (strtolower($search) == 'payment' || strtolower($search) == 'refund') {
                            if (strtolower($search) == 'payment') {
                                $query->where('sales_refunds.id', '=', -1);
                            }
                        } else {
                            $query->where('events.name', 'like', '%' . $search . '%')
                                ->orWhere('sales_order_number', 'like', '%' . $search . '%')
                                ->orWhere('customers.name', 'like', '%' . $search . '%');
                        }
                    })
            )
            ->get();

        $results = [];

        // $results[] = $this->createEmptyLine();

        // $results[] = [
        //     '' => 'Start Date',
        //     '' => ':',
        //     '' => $this->startDate,
        //     '' => '',
        //     '' => '',
        //     '' => '',
        // ];
        // $results[] = [
        //     '' => 'End Date',
        //     '' => ':',
        //     '' => $this->endDate,
        //     '' => '',
        //     '' => '',
        //     '' => '',
        // ];

        // $results[] = $this->createEmptyLine();

        $results[] = [
            'paymentDate' => 'Date',
            'event' => 'Event',
            'salesOrderNumber' => 'Sales Order No.',
            'customer' => 'Customer',
            'paymentType' => 'Payment Type',
            'amount' => 'Payment Amount',
        ];

        foreach ($payments as $payment) {
            $results[] = [
                'paymentDate' => $payment->transaction_date,
                'event' => strtoupper($payment->event_name),
                'salesOrderNumber' => $payment->sales_order_number,
                'customer' => strtoupper($payment->customer),
                'paymentType' => strtoupper($payment->payment_type),
                'amount' => $payment->total_amount,
            ];

            $grandTotalAmount += $payment->total_amount;
        }

        $results[] = [
            '1' => '',
            '2' => '',
            '3' => '',
            '4' => '',
            '5' => 'Grand Total :',
            '6' => $grandTotalAmount,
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
