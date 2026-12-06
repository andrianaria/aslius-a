<?php

namespace App\Exports;

use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class SalesReportByCityExport implements FromCollection
{
    protected $startDate;
    protected $endDate;
    protected $search;

    function __construct($startDate, $endDate, $search)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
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
                $query->where('c.city', 'like', '%' . $searchKeyword . '%');
            });
        }

        $salesReports = $query->get();

        // Initialize results and grand totals
        $results = [];
        $grandTotalQty = 0;
        $grandTotalAmount = 0;

        if ($this->startDate || $this->endDate) {
            $results[] = [
                '2' => 'Start Date',
                '3' => ':',
                '4' => \Carbon\Carbon::parse($this->startDate)->format('d M y'),
            ];
            $results[] = [
                '2' => 'End Date',
                '3' => ':',
                '4' => \Carbon\Carbon::parse($this->endDate)->format('d M y'),
            ];
            $results[] = [
                '2' => 'Keyword Search',
                '3' => ':',
                '4' => $this->search,
            ];
            $results[] = $this->createEmptyLine();
        }

        $results[] = [
            '1' => 'City',
            '2' => 'Qty',
            '3' => 'Total',
        ];

        foreach ($salesReports as $report) {
            $results[] = [
                '1' => $report->city,
                '2' => $report->total_qty,
                '3' => $report->total_gross,
            ];

            $grandTotalQty += $report->total_qty;
            $grandTotalAmount += $report->total_gross;
        }

        $results[] = $this->createEmptyLine();

        $results[] =  [
            '1' => 'Grand Total:',
            '2' => $grandTotalQty,
            '3' => $grandTotalAmount,
        ];

        return new Collection($results);
    }

    private function createEmptyLine()
    {
        return [
            '1' => '',
            '2' => '',
            '3' => '',
        ];
    }
}
