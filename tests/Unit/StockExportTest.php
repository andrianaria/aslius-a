<?php

namespace Tests\Unit;

use App\Exports\StockListExport;
use App\Models\Product;
use App\Models\Stock;
use Tests\Support\BusinessTestCase;

class StockExportTest extends BusinessTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        foreach ([['000123', true, 1, 1, 5, 3], ['999999999999999999', true, 2, 2, 0, 0], ['INACTIVE', false, 1, 1, 99, 99]] as [$upc, $active, $category, $brand, $us, $jkt]) {
            $product = Product::create(['name' => 'Product '.$upc, 'upc' => $upc, 'is_active' => $active, 'category_id' => $category, 'brand_id' => $brand]);
            Stock::create(['product_id' => $product->id, 'warehouse_id' => 1, 'stock_in_hand' => $us]);
            Stock::create(['product_id' => $product->id, 'warehouse_id' => 2, 'stock_in_hand' => $jkt]);
        }
    }

    public function test_only_active_products_and_correct_totals_are_exported(): void
    {
        $rows = (new StockListExport())->collection();
        $this->assertFalse($rows->contains('upc', 'INACTIVE'));
        $this->assertEquals(2, $rows->firstWhere('upc', 'Total Products')['category']);
        $this->assertEquals(5, $rows->firstWhere('upc', 'Total US Stock')['category']);
        $this->assertEquals(3, $rows->firstWhere('upc', 'Total JKT Stock')['category']);
        $this->assertSame('000123', $rows->firstWhere('upc', '000123')['upc']);
        $this->assertSame('999999999999999999', $rows->firstWhere('upc', '999999999999999999')['upc']);
    }

    public static function filters(): array
    {
        return ['upc' => ['000123', '', '', false], 'category' => ['', 1, '', false],
            'brand' => ['', '', 1, false], 'hide zero' => ['', '', '', true],
            'combined' => ['000', 1, 1, true]];
    }

    /** @dataProvider filters */
    public function test_export_uses_current_filters($search, $category, $brand, bool $hideZero): void
    {
        $rows = (new StockListExport($search, $category, $brand, $hideZero))->collection();
        $this->assertEquals(1, $rows->firstWhere('upc', 'Total Products')['category']);
        $this->assertTrue($rows->contains('upc', '000123'));
        $this->assertFalse($rows->contains('upc', '999999999999999999'));
    }

    public function test_empty_search_result_has_zero_totals(): void
    {
        $rows = (new StockListExport('missing'))->collection();
        foreach (['Total Products', 'Total US Stock', 'Total JKT Stock'] as $label) {
            $this->assertEquals(0, $rows->firstWhere('upc', $label)['category']);
        }
    }
}
