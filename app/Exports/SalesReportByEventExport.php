<?php

namespace App\Exports;

use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class SalesReportByEventExport implements FromCollection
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
            ->groupBy('e.name', 'cat.name', 'b.name', 'p.upc', 'p.name', 'p.color', 'p.size')
            ->orderBy('total_qty', 'desc');

        if ($this->startDate) {
            $query->where('e.date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('e.date', '<=', $this->endDate);
        }

        if ($this->search) {
            $searchKeyword = $this->search;
            $query->where(function ($query) use ($searchKeyword) {
                $query->where('p.name', 'like', '%' . $searchKeyword . '%')
                    ->orWhere('e.name', 'like', '%' . $searchKeyword . '%');
            });
        }

        $salesReports = $query->get()->groupBy('event')->map(function ($items, $eventName) {
            $totalQty = $items->sum('total_qty');
            $totalGross = $items->sum('total_gross');
            return [
                'name' => $eventName,
                'total_qty' => $totalQty,
                'total_gross' => $totalGross,
                'products' => $items
            ];
        });

        // Initialize results and grand totals
        $results = [];
        $grandTotalQty = 0;
        $grandTotalAmount = 0;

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
                '4' => $this->search,
                '5' => '',
                '6' => '',
            ];
            $results[] = $this->createEmptyLine();
        }

        $results[] = [
            '1' => 'Event',
            '2' => '',
            '3' => 'Qty',
            '4' => 'Total',
            '5' => '',
            '6' => '',
        ];

        foreach ($salesReports as $report) {
            $results[] = [
                '1' => $report['name'],
                '2' => '',
                '3' => $report['total_qty'],
                '4' => $report['total_gross'],
                '5' => '',
                '6' => '',
            ];

            foreach ($report['products'] as $item) {
                $results[] = [
                    '1' => '',
                    '2' => $item->name . ' ' . $item->color . ' ' . $item->size,
                    '3' => $item->total_qty,
                    '4' => $item->total_gross,
                    '5' => '',
                    '6' => '',
                ];
            }

            $grandTotalQty += $report['total_qty'];
            $grandTotalAmount += $report['total_gross'];
        }

        $results[] = $this->createEmptyLine();

        $results[] =  [
            '1' => '',
            '2' => 'Grand Total:',
            '3' => $grandTotalQty,
            '4' => $grandTotalAmount,
            '5' => '',
            '6' => '',
        ];

        return new Collection($results);
    }

    private function createEmptyLine()
    {
        return [
            '1' => '',
            '2' => '',
            '3' => '',
            '4' => '',
            '5' => '',
            '6' => '',
        ];
    }
}
