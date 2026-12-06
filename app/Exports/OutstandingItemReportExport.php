<?php

namespace App\Exports;

use App\Models\Event;
use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class OutstandingItemReportExport implements FromCollection
{
    protected $startDate;
    protected $endDate;
    protected $search;
    protected $eventId;

    function __construct($eventId, $search)
    {
        $this->search = $search;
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
            ->join('products as p', 'soi.product_id', '=', 'p.id')
            ->join('categories as cat', 'p.category_id', '=', 'cat.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->leftJoin('stocks as s', function ($join) {
                $join->on('p.id', '=', 's.product_id')
                    ->where('s.warehouse_id', 1);
            })
            // 👇 Subquery joins purchase_order_items + purchase_orders and filters by PO.order_date > SO.order_date
            ->leftJoin(DB::raw('
            (
                SELECT
                    poi.product_id,
                    so_inner.event_id,
                    SUM(poi.quantity) as qty_purchased
                FROM purchase_order_items poi
                JOIN purchase_orders po ON po.id = poi.purchase_order_id
                JOIN sales_order_items soi_inner ON soi_inner.product_id = poi.product_id
                JOIN sales_orders so_inner ON so_inner.id = soi_inner.sales_order_id
                WHERE po.created_at > so_inner.order_date
                GROUP BY poi.product_id, so_inner.event_id
            ) as poi_summary
        '), function ($join) {
                $join->on('soi.product_id', '=', 'poi_summary.product_id')
                    ->on('so.event_id', '=', 'poi_summary.event_id'); // 👈 ensure same event
            })
            ->select(
                'e.name as event_name',
                'cat.name as category_name',
                'b.name as brand_name',
                'p.name as product_name',
                'p.upc',
                'p.size',
                'p.color',
                DB::raw('SUM(soi.quantity - soi.stock_fulfilled) as stock_not_fulfilled'),
                DB::raw('COALESCE(SUM(poi_summary.qty_purchased), 0) as qty_already_purchased'),
                DB::raw('GREATEST(SUM(soi.quantity - soi.stock_fulfilled) - COALESCE(SUM(poi_summary.qty_purchased), 0), 0) as stock_need_to_purchase')

            )
            ->whereRaw('(soi.quantity - soi.stock_fulfilled) > 0')
            ->havingRaw('stock_need_to_purchase > 0'); // only show what's really still needed

        if (!empty($searchKeyword)) {
            $query = $query->where(function ($query) use ($searchKeyword) {
                $query->where('p.name', 'like', '%' . $searchKeyword . '%')
                    ->orWhere('p.upc', 'like', '%' . $searchKeyword . '%')
                    ->orWhere('cat.name', 'like', '%' . $searchKeyword . '%')
                    ->orWhere('b.name', 'like', '%' . $searchKeyword . '%');
            });
        }

        if ($this->eventId) {
            $query->where('so.event_id', $this->eventId);
        }

        $query = $query->groupBy('e.name', 'p.id', 'cat.name', 'b.name', 'p.upc', 'p.name', 'p.size', 'p.color');

        $outstandingItems = $query->get();

        $results[] = [
            '2' => 'Keyword Search',
            '3' => ':',
            '4' => $this->search,
        ];
        if ($this->eventId) {
            $results[] = [
                '2' => 'Event',
                '3' => ':',
                '4' => Event::find($this->eventId)->name,
            ];
        }
        $results[] = $this->createEmptyLine();

        // first row
        $results[] = [
            'event' => 'Event',
            'productUpc' => 'UPC',
            'categoryName' => 'Category',
            'brandName' => 'Brand',
            'productName' => 'Product',
            'size' => 'Size',
            'color' => 'Color',
            'unfulfilled' => 'Unfulfilled Stock',
            'purchased' => 'Stock Purchased',
            'needToPurchase' => 'Outstanding Qty'
        ];

        foreach ($outstandingItems as $item) {
            $event = $item->event_name;
            $productUpc = $item->upc;
            $productName = strtoupper($item->product_name);
            $categoryName = strtoupper($item->category_name);
            $brandName = strtoupper($item->brand_name);
            $size = strtoupper($item->size);
            $color = strtoupper($item->color);
            $unfulfilled = $item->stock_not_fulfilled;
            $purchased = $item->qty_already_purchased;
            $needToPurchase = $item->stock_need_to_purchase;

            // Create an array with the required information
            $results[] = [
                'event' => $event,
                'productUpc' => $productUpc,
                'categoryName' => $categoryName,
                'brandName' => $brandName,
                'productName' => $productName,
                'size' => $size,
                'color' => $color,
                'unfulfilled' => $unfulfilled,
                'purchased' => $purchased,
                'needToPurchase' => $needToPurchase,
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
