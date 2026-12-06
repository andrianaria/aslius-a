<?php

namespace App\Exports;

use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class UsStockReportExport implements FromCollection
{
    protected $search;

    function __construct($search)
    {
        $this->search = $search;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query =  DB::table('products as p')
            ->join('categories as cat', 'p.category_id', '=', 'cat.id')
            ->join('brands as b', 'p.brand_id', '=', 'b.id')
            ->join('stocks as s', function ($join) {
                $join->on('p.id', '=', 's.product_id')
                    ->where('s.warehouse_id', 1);
            })
            ->leftJoin('purchase_order_items as poi', 'p.id', '=', 'poi.product_id')
            ->leftJoin('purchase_orders as po', 'poi.purchase_order_id', '=', 'po.id')
            ->select(
                'p.upc',
                'cat.name as category_name',
                'b.name as brand_name',
                'p.name as product_name',
                DB::raw("CONCAT(cat.name, '-', b.name, '-', p.name) as name"),
                DB::raw('SUM(s.stock_in_hand) as stock_in_hand'),
                DB::raw('SUM(poi.buying_total / poi.quantity * LEAST(poi.quantity, s.stock_in_hand)) as total_cogs')
            )
            ->groupBy('p.upc', 'cat.name', 'b.name', 'p.name')
            ->orderBy('p.upc', 'asc');

        if (!empty($searchKeyword)) {
            $query->where(function ($query) use ($searchKeyword) {
                $query->where('p.name', 'like', '%' . $searchKeyword . '%')
                    ->orWhere('cat.name', 'like', '%' . $searchKeyword . '%')
                    ->orWhere('b.name', 'like', '%' . $searchKeyword . '%');
            });
        }
        $usStockReports = $query->get();

        // first row
        $results[] = [
            'upc' => 'UPC',
            'categoryName' => 'Category',
            'brandName' => 'Brand',
            'productName' => 'Product',
            'stockInHand' => 'Stock in Hand',
            'total' => 'Total COGS ($)',
        ];

        $totalAssets = 0;

        foreach ($usStockReports as $item) {
            $upc = $item->upc;
            $productName = strtoupper($item->product_name);
            $categoryName = strtoupper($item->category_name);
            $brandName = strtoupper($item->brand_name);
            $stockInHand = $item->stock_in_hand;
            $total = $item->total_cogs;

            // Create an array with the required information
            $results[] = [
                'upc' => $upc,
                'categoryName' => $categoryName,
                'brandName' => $brandName,
                'productName' => $productName,
                'stockInHand' => $stockInHand,
                'total' => $total,
            ];

            $totalAssets += $total;
        }

        $results[] = [
            '1' => '',
            '2' => '',
            '3' => '',
            '4' => 'TOTAL',
            '5' => ':',
            '6' => $totalAssets,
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
