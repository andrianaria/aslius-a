<?php

namespace App\Exports;

use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class SalesReportExport implements FromCollection
{
    protected $startDate;
    protected $endDate;
    protected $search;
    protected $eventId;
    protected $brandId;

    function __construct($startDate, $endDate, $search, $eventId, $brandId)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
        $this->eventId = $eventId;
        $this->brandId = $brandId;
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
                    ->where('is_canceled', false);
            })
            ->join('events as e', 'so.event_id', '=', 'e.id')
            ->join('customers as c', 'so.customer_id', '=', 'c.id')
            ->select(
                'e.name as event',
                'so.order_date',
                'so.sales_order_number',
                'p.upc as product_upc',
                'cat.name as category_name',
                'b.name as brand_name',
                'p.name as product_name',
                'p.size',
                'p.color',
                's.quantity as quantity_ordered',
                's.price',
                's.total_amount'
            );

        if ($this->startDate) {
            $query->where('so.order_date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('so.order_date', '<=', $this->endDate);
        }

        if ($this->search) {
            $searchKeyword = strtolower($this->search);
            $query->where(function ($query) use ($searchKeyword) {
                $query->where(DB::raw('LOWER(p.name)'), 'like', '%' . $searchKeyword . '%')
                    ->orWhere(DB::raw('LOWER(cat.name)'), 'like', '%' . $searchKeyword . '%')
                    ->orWhere(DB::raw('LOWER(b.name)'), 'like', '%' . $searchKeyword . '%')
                    ->orWhere(DB::raw('LOWER(so.sales_order_number)'), 'like', '%' . $searchKeyword . '%')
                    ->orWhere(DB::raw('LOWER(e.name)'), 'like', '%' . $searchKeyword . '%');
            });
        }

        if ($this->brandId) {
            $query->where('p.brand_id', $this->brandId);
        }

        if ($this->eventId) {
            $query->where('so.event_id', $this->eventId);
        }

        // Execute the query and retrieve the data
        $salesOrders = $query->get();

        // Initialize results and grand totals
        $results = [];
        $grandTotalQty = 0;
        $grandTotalAmount = 0;

        // first row
        $results[] = [
            'event' => 'Event',
            'date' => 'Order Date',
            'salesOrderNumber' => 'Order Number',
            'product_upc' => 'UPC',
            'category_name' => 'Category',
            'brand_name' => 'Brand',
            'product_name' => 'Product',
            'size' => 'Size',
            'color' => 'Color',
            // 'purchase_price_usd' => 'Purchase Price ($)',
            // 'purchase_price_rp' => 'Purchase Price (Rp)',
            'quantity_ordered' => 'Qty',
            'price' => 'Selling Price',
            'total_amount' => 'Gross Total',
            // 'purchase_amount_rp' => 'Cost Price',
            // 'profit' => 'Profit',
        ];

        foreach ($salesOrders as $order) {
            $results[] = [
                'event' => $order->event,
                'date' => \Carbon\Carbon::parse($order->order_date)->format('Y-m-d'),
                'salesOrderNumber' => $order->sales_order_number,
                'product_upc' => $order->product_upc,
                'category_name' => strtoupper($order->category_name),
                'brand_name' => strtoupper($order->brand_name),
                'product_name' => strtoupper($order->product_name),
                'size' => strtoupper($order->size),
                'color' => strtoupper($order->color),
                'quantity_ordered' => $order->quantity_ordered,
                'price' => $order->price,
                'total_amount' => $order->total_amount,
            ];

            $grandTotalQty += $order->quantity_ordered;
            $grandTotalAmount += $order->total_amount;
        }

        // $results[] = $this->createEmptyLine();

        $results[] = [
            'event' => '',
            'date' => '',
            'salesOrderNumber' => '',
            'product_upc' => '',
            'category_name' => '',
            'brand_name' => '',
            'product_name' => '',
            'size' => '',
            'color' => 'Grand Total:',
            'quantity_ordered' => $grandTotalQty,
            'price' => '',
            'total_amount' => $grandTotalAmount,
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
            '' => '',
            '' => '',
            '' => '',
            '' => '',
        ];
    }
}
