<?php

namespace App\Exports;

use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class ProfitLossReportExport implements FromCollection
{
    protected $startDate;
    protected $endDate;

    function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $grandTotalAmount = 0;
        $grandTotalCogs = 0;
        $grandTotalProfit = 0;
        $orders = SalesOrder::with([
            'customer',
            'event',
            'salesOrderItems',
            'salesOrderItems.salesOrderItemPullStocks',
            'salesOrderItems.salesOrderItemPullStocks.packingLabelItem'
        ])
            ->where('is_canceled', false)
            // ->whereBetween('order_date', [$this->startDate, $this->endDate]);
            ->get();
        // dd($orders);
        $results = [];

        $results[] = $this->createEmptyLine();

        $results[] = [
            '1' => 'Start Date',
            '2' => ':',
            '3' => $this->startDate,
            '4' => '',
            '5' => '',
            '6' => '',
        ];
        $results[] = [
            '1' => 'End Date',
            '2' => ':',
            '3' => $this->endDate,
            '4' => '',
            '5' => '',
            '6' => '',
        ];

        $results[] = $this->createEmptyLine();
        $results[] = $this->createEmptyLine();

        $results[] = [
            'orderDate' => 'Date',
            'salesOrderNumber' => 'Sales Order No.',
            'event' => 'Event',
            'customer' => 'Customer',
            'totalAmount' => 'Total Amount',
            'totalCogs' => 'Total COGS',
            'profit' => 'Profit',
        ];

        foreach ($orders as $item) {
            $totalCogs = 0;
            foreach ($item->salesOrderItems as $salesOrderItem) {
                $salesOrderItemPullStock =
                    $salesOrderItem->salesOrderItemPullStock ?? [];
                foreach ($salesOrderItemPullStock as $pullStock) {
                    $totalCogs +=
                        $pullStock->packingLabelItem->total_cogs_in_idr ?? 0;
                }
            }
            $profit = $item->total_amount - $totalCogs;
            $results[] = [
                'orderDate' => \Carbon\Carbon::parse($item->order_date)->format('d M Y'),
                'salesOrderNumber' => $item->sales_order_number,
                'event' => strtoupper($item->event->name),
                'customer' => strtoupper($item->customer->name),
                'totalAmount' => number_format($item->total_amount, 2, ',', '.'),
                'totalCogs' => number_format($totalCogs, 2, ',', '.'),
                'profit' => number_format($profit, 2, ',', '.'),
            ];

            if ($item->salesOrderItems) {
                foreach ($item->salesOrderItems as $salesOrderItem) {
                    $totalCogs = 0;
                    $salesOrderItemPullStock =
                        $salesOrderItem->salesOrderItemPullStock ?? []; // Default to an empty array if null
                    foreach ($salesOrderItemPullStock as $pullStock) {
                        $totalCogs +=
                            $pullStock->packingLabelItem->total_cogs_in_idr ??
                            0;
                    }
                    $profit = $salesOrderItem->total_amount - $totalCogs;

                    $results[] = [
                        'orderDate' => '',
                        'salesOrderNumber' => '',
                        'event' => strtoupper($salesOrderItem->product->upc . ' | ' .
                            $salesOrderItem->product->category->name . ' - ' .
                            $salesOrderItem->product->brand->name . ' - ' .
                            $salesOrderItem->product->name
                            . ' (' . $salesOrderItem->product->color . ' - ' .
                            $salesOrderItem->product->size . ')'),
                        'customer' => '',
                        'totalAmount' => number_format($salesOrderItem->total_amount, 2, ',', '.'),
                        'totalCogs' => number_format($totalCogs, 2, ',', '.'),
                        'profit' => number_format($profit, 2, ',', '.'),
                    ];
                }
            }

            $grandTotalAmount += $item->total_amount;
            $grandTotalCogs += $totalCogs;
            $grandTotalProfit += $profit;
        }

        $results[] = [
            '1' => '',
            '2' => '',
            '3' => '',
            '4' => 'Grand Total :',
            '5' => number_format($grandTotalAmount, 2, ',', '.'),
            '6' => number_format($grandTotalCogs, 2, ',', '.'),
            '7' => number_format($grandTotalProfit, 2, ',', '.'),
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
