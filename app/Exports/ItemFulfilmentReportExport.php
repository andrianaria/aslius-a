<?php

namespace App\Exports;

use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class ItemFulfilmentReportExport implements FromCollection
{
    protected $startDate;
    protected $endDate;
    protected $search;
    protected $customerId;
    protected $eventId;

    function __construct($eventId, $customerId, $search)
    {
        $this->search = $search;
        $this->customerId = $customerId;
        $this->eventId = $eventId;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $searchKeyword = $this->search;

        $query = DB::table('sales_order_items as soi')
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

        if (!empty($searchKeyword)) {
            $query = $query->where(function ($query) use ($searchKeyword) {
                $query->where('p.name', 'like', '%' . $searchKeyword . '%')
                    ->orWhere('cat.name', 'like', '%' . $searchKeyword . '%')
                    ->orWhere('b.name', 'like', '%' . $searchKeyword . '%');
            });
        }

        if ($this->eventId) {
            $query->where('so.event_id', $this->eventId);
        }

        if ($this->customerId) {
            $query->where('c.id', $this->customerId);
        }

        $query = $query->groupBy('e.name', 'so.sales_order_number', 'c.name', 'p.id', 'cat.name', 'b.name', 'p.upc', 'p.name', 'p.size', 'p.color');

        $itemFulfilments = $query->get();

        // first row
        $results[] = [
            'event' => 'Event',
            'salesOrderNumber' => 'Order Number',
            'customer' => 'Customer',
            'productUpc' => 'UPC',
            'categoryName' => 'Category',
            'brandName' => 'Brand',
            'productName' => 'Product',
            'size' => 'Size',
            'color' => 'Color',
            'unfulfilled' => 'Unfulfilled Stock',
        ];

        foreach ($itemFulfilments as $item) {
            $event = $item->event_name;
            $salesOrderNumber = $item->sales_order_number;
            $customer = strtoupper($item->customer_name);
            $productUpc = $item->upc;
            $productName = strtoupper($item->product_name);
            $categoryName = strtoupper($item->category_name);
            $brandName = strtoupper($item->brand_name);
            $size = strtoupper($item->size);
            $color = strtoupper($item->color);
            $unfulfilled = $item->stock_not_fulfilled;

            // Create an array with the required information
            $results[] = [
                'event' => $event,
                'salesOrderNumber' => $salesOrderNumber,
                'customer' => $customer,
                'productUpc' => $productUpc,
                'categoryName' => $categoryName,
                'brandName' => $brandName,
                'productName' => $productName,
                'size' => $size,
                'color' => $color,
                'unfulfilled' => $unfulfilled,
            ];
        }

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
