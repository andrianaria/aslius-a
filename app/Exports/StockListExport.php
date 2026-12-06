<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class StockListExport implements FromCollection, WithEvents, ShouldAutoSize
{
    private int $dataRowCount = 0;

    public function __construct(
        private $search = '',
        private $categoryId = '',
        private $brandId = '',
        private $hideZeroStock = false,
        private $sortBy = 'product_id',
        private $sortDirection = 'desc',
    ) {
    }

    public function collection()
    {
        $query = DB::table('stocks')
            ->leftJoin('products', 'stocks.product_id', '=', 'products.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.is_active', true);

        if ($this->search) {
            $query->where(function ($subQuery) {
                $subQuery->where('products.name', 'like', '%' . $this->search . '%')
                    ->orWhere('products.upc', 'like', '%' . $this->search . '%')
                    ->orWhere('brands.name', 'like', '%' . $this->search . '%')
                    ->orWhere('categories.name', 'like', '%' . $this->search . '%')
                    ->orWhere('products.color', 'like', '%' . $this->search . '%')
                    ->orWhere('products.size', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->categoryId) {
            $query->where('products.category_id', $this->categoryId);
        }

        if ($this->brandId) {
            $query->where('products.brand_id', $this->brandId);
        }

        $query->select(
            'products.upc',
            'categories.name as category_name',
            'brands.name as brand_name',
            'products.name',
            'products.color',
            'products.size',
            DB::raw('SUM(CASE WHEN stocks.warehouse_id = 1 THEN stocks.stock_in_hand ELSE 0 END) AS us_stock'),
            DB::raw('SUM(CASE WHEN stocks.warehouse_id = 2 THEN stocks.stock_in_hand ELSE 0 END) AS jkt_stock'),
            DB::raw('SUM(CASE WHEN stocks.warehouse_id = 1 THEN stocks.stock_in_transit ELSE 0 END) AS stock_in_transit')
        );

        $sortMap = [
            'product_id' => 'stocks.product_id',
            'upc' => 'products.upc',
            'category_name' => 'category_name',
            'brand_name' => 'brand_name',
            'name' => 'products.name',
            'color' => 'products.color',
            'size' => 'products.size',
            'us_stock' => 'us_stock',
            'jkt_stock' => 'jkt_stock',
            'stock_in_transit' => 'stock_in_transit',
        ];

        $sortColumn = $sortMap[$this->sortBy] ?? 'stocks.product_id';

        $rows = $query->groupBy(
            'stocks.product_id',
            'products.upc',
            'products.name',
            'products.color',
            'products.size',
            'brands.name',
            'categories.name'
        )
            ->when($this->hideZeroStock, function ($query) {
                $query->havingRaw('SUM(CASE WHEN stocks.warehouse_id = 1 THEN stocks.stock_in_hand ELSE 0 END) > 0
                    OR SUM(CASE WHEN stocks.warehouse_id = 2 THEN stocks.stock_in_hand ELSE 0 END) > 0');
            })
            ->orderBy($sortColumn, $this->sortDirection)
            ->get();

        $results = collect([
            [
                'upc' => 'UPC',
                'category' => 'Category',
                'brand' => 'Brand',
                'description' => 'Description',
                'color' => 'Color',
                'size' => 'Size',
                'us_stock' => 'US Stock',
                'jkt_stock' => 'JKT Stock',
                'stock_in_transit' => 'Stock in transit',
            ],
        ]);

        $totalUsStock = 0;
        $totalJktStock = 0;

        foreach ($rows as $row) {
            $results->push([
                'upc' => $row->upc ?? '',
                'category' => $row->category_name,
                'brand' => $row->brand_name,
                'description' => $row->name,
                'color' => $row->color,
                'size' => $row->size,
                'us_stock' => $row->us_stock,
                'jkt_stock' => $row->jkt_stock,
                'stock_in_transit' => $row->stock_in_transit,
            ]);

            $totalUsStock += $row->us_stock;
            $totalJktStock += $row->jkt_stock;
        }

        $this->dataRowCount = $rows->count();

        $results->push([
            'upc' => '',
            'category' => '',
            'brand' => '',
            'description' => '',
            'color' => '',
            'size' => '',
            'us_stock' => '',
            'jkt_stock' => '',
            'stock_in_transit' => '',
        ]);

        $results->push([
            'upc' => 'Total Products',
            'category' => $rows->count(),
            'brand' => '',
            'description' => '',
            'color' => '',
            'size' => '',
            'us_stock' => '',
            'jkt_stock' => '',
            'stock_in_transit' => '',
        ]);

        $results->push([
            'upc' => 'Total US Stock',
            'category' => $totalUsStock,
            'brand' => '',
            'description' => '',
            'color' => '',
            'size' => '',
            'us_stock' => '',
            'jkt_stock' => '',
            'stock_in_transit' => '',
        ]);

        $results->push([
            'upc' => 'Total JKT Stock',
            'category' => $totalJktStock,
            'brand' => '',
            'description' => '',
            'color' => '',
            'size' => '',
            'us_stock' => '',
            'jkt_stock' => '',
            'stock_in_transit' => '',
        ]);

        return new Collection($results);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                for ($row = 2; $row <= $this->dataRowCount + 1; $row++) {
                    $cell = 'A' . $row;
                    $value = (string) $event->sheet->getCell($cell)->getValue();
                    $event->sheet->setCellValueExplicit($cell, $value, DataType::TYPE_STRING);
                }
            },
        ];
    }
}
