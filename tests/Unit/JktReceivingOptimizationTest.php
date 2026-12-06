<?php

namespace Tests\Unit;

use App\Http\Livewire\ProcessJktReceiving;
use App\Models\PackingLabelItem;
use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class JktReceivingOptimizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Never migrate or reset the application's configured MySQL database.
        config(['database.default' => 'receiving_test', 'database.connections.receiving_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        Auth::shouldReceive('user')->andReturn((object) ['merchant_id' => 1]);

        foreach (['packing_labels', 'packing_label_items', 'products', 'categories', 'brands', 'stocks', 'jkt_receiving', 'stock_movement_logs'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->timestamps();
                $table->integer('created_by')->nullable();
                $table->integer('updated_by')->nullable();
                foreach (['name', 'upc', 'internal_barcode', 'color', 'size', 'product_name', 'product_upc', 'packing_label_number', 'remarks', 'status'] as $column) {
                    $table->string($column)->nullable();
                }
                foreach (['product_id', 'packing_label_id', 'packing_label_item_id', 'category_id', 'brand_id', 'warehouse_id', 'destination_warehouse_id', 'received_by'] as $column) {
                    $table->integer($column)->nullable();
                }
                foreach (['quantity', 'stock_received', 'stock_in_hand', 'stock_in_transit', 'box'] as $column) {
                    $table->integer($column)->default(0);
                }
                $table->boolean('is_active')->default(true);
                $table->boolean('jkt_stock')->default(false);
                $table->boolean('jkt_received')->default(false);
                $table->boolean('is_received')->default(false);
                $table->timestamp('received_at')->nullable();
                if ($name === 'jkt_receiving') {
                    $table->index(['packing_label_id', 'packing_label_item_id']);
                }
            });
        }
        DB::table('packing_labels')->insert(['id' => 1, 'packing_label_number' => 'TEST PL']);
        DB::table('categories')->insert(['id' => 1, 'name' => 'Shoes']);
        DB::table('brands')->insert(['id' => 1, 'name' => 'Test brand']);
        Product::create(['id' => 1, 'name' => 'Test product', 'upc' => '001234567890', 'category_id' => 1, 'brand_id' => 1]);
        PackingLabelItem::create(['packing_label_id' => 1, 'product_id' => 1, 'product_name' => 'Test product', 'product_upc' => '001234567890', 'quantity' => 5, 'box' => 1]);
    }

    private function receiving(): ProcessJktReceiving
    {
        $component = new ProcessJktReceiving();
        $component->mount(1);

        return $component;
    }

    public function test_exact_upc_scan_skips_autocomplete_and_records_stock(): void
    {
        $component = $this->receiving();
        DB::enableQueryLog();
        $component->stockUpc = '001234567890';
        $component->updatedStockUpc($component->stockUpc);
        $this->assertSame(1, DB::table('jkt_receiving')->count());
        $this->assertSame(1, (int) DB::table('stocks')->where('warehouse_id', 2)->value('stock_in_hand'));
        $this->assertSame(1, $component->totalReceived);
        $this->assertSame('', $component->stockUpc);
        $this->assertEmpty($component->products);
        foreach (DB::getQueryLog() as $query) {
            $this->assertStringNotContainsString(' like ', strtolower($query['query']));
        }
    }

    public function test_autocomplete_eager_loads_relations_and_excludes_inactive_products(): void
    {
        Product::create(['name' => 'Test inactive', 'upc' => '999', 'is_active' => false]);
        $component = $this->receiving();
        $component->stockUpc = 'Test';
        $component->updatedStockUpc('Test');
        $this->assertCount(1, $component->products);
        $this->assertTrue($component->products->first()->relationLoaded('category'));
        $this->assertTrue($component->products->first()->relationLoaded('brand'));
        $this->assertSame(0, DB::table('jkt_receiving')->count());
    }

    public function test_plus_minus_and_absolute_quantity_keep_stock_and_logs_consistent(): void
    {
        $component = $this->receiving();
        $component->increaseStock(0, 1);
        $component->updateStockInput(0, 1, 3);
        $component->decreaseStock(0, 1);
        $this->assertSame(2, DB::table('jkt_receiving')->count());
        $this->assertSame(2, (int) PackingLabelItem::find(1)->stock_received);
        $this->assertSame(2, (int) DB::table('stocks')->where('warehouse_id', 2)->value('stock_in_hand'));
        $this->assertSame(4, DB::table('stock_movement_logs')->count());
        $this->assertSame(2, $component->totalReceived);
        $component->updateStockInput(0, 1, 0);
        $component->decreaseStock(0, 1);
        $this->assertSame(0, DB::table('jkt_receiving')->count());
        $this->assertSame(0, $component->totalReceived);
    }

    public function test_normal_scan_does_not_rewrite_unrelated_items(): void
    {
        $component = $this->receiving();
        PackingLabelItem::create(['packing_label_id' => 1, 'product_id' => 1, 'quantity' => 2, 'box' => 2, 'updated_by' => 77]);
        DB::enableQueryLog();
        $component->increaseStock(0, 1);
        $this->assertSame(77, (int) PackingLabelItem::find(2)->updated_by);
        $this->assertSame(2, $component->totalBox);
        $writes = array_filter(DB::getQueryLog(), fn ($query) => str_starts_with(strtolower($query['query']), 'update "packing_label_items"'));
        $this->assertCount(1, $writes);
    }

    public function test_filter_preserves_original_indexes_for_quantity_actions(): void
    {
        $component = new ProcessJktReceiving();
        $property = new \ReflectionProperty($component, 'items');
        $property->setAccessible(true);
        $property->setValue($component, [0 => ['id' => 10, 'upc' => '111'], 1 => ['id' => 20, 'upc' => '00222']]);
        $component->itemSearch = '00222';
        $this->assertSame([1], array_keys($component->getFilteredItemsProperty()));
        $this->assertSame(20, $component->getFilteredItemsProperty()[1]['id']);
        $component->itemSearch = 'missing';
        $this->assertSame([], $component->getFilteredItemsProperty());
    }

    public function test_product_outside_packing_label_can_still_be_received(): void
    {
        $component = $this->receiving();
        $product = Product::create(['name' => 'Extra product', 'upc' => '000999']);
        $component->addStock($product->id);
        $this->assertSame(2, DB::table('packing_label_items')->count());
        $this->assertSame(1, DB::table('jkt_receiving')->where('product_id', $product->id)->count());
        $this->assertSame(1, $component->totalReceived);
    }

    public function test_manual_receiving_keeps_planned_and_received_quantity_in_sync(): void
    {
        DB::table('packing_labels')->where('id', 1)->update(['jkt_stock' => true]);
        DB::table('packing_label_items')->where('id', 1)->update(['quantity' => 0]);
        $component = $this->receiving();
        $component->addStock(1);
        $component->increaseStock(0, 1);
        $component->decreaseStock(0, 1);
        $this->assertSame(1, $component->totalQty);
        $this->assertSame(1, $component->totalReceived);
        $this->assertSame(1, (int) DB::table('stocks')->where('warehouse_id', 2)->value('stock_in_hand'));
    }

    public function test_opening_receiving_repairs_orphan_links_but_preserves_valid_boxes(): void
    {
        PackingLabelItem::create(['packing_label_id' => 1, 'product_id' => 1, 'quantity' => 2, 'box' => 2]);
        DB::table('jkt_receiving')->insert([
            ['packing_label_id' => 1, 'packing_label_item_id' => null, 'product_id' => 1],
            ['packing_label_id' => 1, 'packing_label_item_id' => 2, 'product_id' => 1],
        ]);
        $component = $this->receiving();
        $this->assertSame(1, (int) DB::table('jkt_receiving')->where('id', 1)->value('packing_label_item_id'));
        $this->assertSame(2, (int) DB::table('jkt_receiving')->where('id', 2)->value('packing_label_item_id'));
        $this->assertSame(2, $component->totalReceived);
        $this->assertSame(1, (int) PackingLabelItem::find(1)->stock_received);
        $this->assertSame(1, (int) PackingLabelItem::find(2)->stock_received);
    }

    public function test_zero_quantity_item_cannot_be_incremented_using_buttons(): void
    {
        DB::table('packing_label_items')->where('id', 1)->update(['quantity' => 0]);
        $component = $this->receiving();
        $component->increaseStock(0, 1);
        $this->assertSame(0, DB::table('jkt_receiving')->count());
        $this->assertSame(0, DB::table('stocks')->count());
    }

    public function test_pagination_searches_items_beyond_the_current_page(): void
    {
        $component = new ProcessJktReceiving();
        $property = new \ReflectionProperty($component, 'items');
        $property->setAccessible(true);
        $property->setValue($component, array_map(fn ($id) => ['id' => $id, 'upc' => 'UPC-'.$id], range(1, 120)));
        $this->assertCount(50, $component->getVisibleItemsProperty());
        $component->changeItemsPage(3);
        $this->assertCount(20, $component->getVisibleItemsProperty());
        $component->itemSearch = 'UPC-120';
        $component->updatedItemSearch();
        $this->assertSame(120, $component->getVisibleItemsProperty()[119]['id']);
        $this->assertSame(1, $component->itemsPage);
        $this->assertArrayNotHasKey('items', get_object_vars($component));
    }

    public function test_bulk_quantity_keeps_unit_records_and_uses_chunked_inserts(): void
    {
        $component = $this->receiving();
        DB::enableQueryLog();
        $component->updateStockInput(0, 1, 125);
        $this->assertSame(125, DB::table('jkt_receiving')->count());
        $this->assertSame(125, DB::table('stock_movement_logs')->where('quantity', 1)->count());
        $inserts = array_filter(DB::getQueryLog(), fn ($query) => str_starts_with(strtolower($query['query']), 'insert into "jkt_receiving"'));
        $this->assertCount(3, $inserts);
        $component->updateStockInput(0, 1, 2);
        $this->assertSame(2, DB::table('jkt_receiving')->count());
        $this->assertSame(123, DB::table('stock_movement_logs')->where('status', 'canceled')->count());
        $this->assertSame(2, (int) DB::table('stocks')->where('warehouse_id', 2)->value('stock_in_hand'));
        $this->assertSame(2, $component->totalReceived);
    }

    public function test_render_reloads_server_only_items_after_a_new_request(): void
    {
        $component = new ProcessJktReceiving();
        $component->packingLabelId = 1;
        $component->render();
        $this->assertCount(1, $component->getVisibleItemsProperty());
        $this->assertSame(5, $component->totalQty);
        $this->assertFalse($component->packingLabel->relationLoaded('packingLabelItems'));
    }

    public function test_bulk_decrease_cannot_remove_more_than_received(): void
    {
        $component = $this->receiving();
        $component->increaseStockByAmount(0, 1, 60);
        $component->decreaseStockByAmount(0, 1, 61);
        $this->assertSame(60, DB::table('jkt_receiving')->count());
        $this->assertSame(60, DB::table('stock_movement_logs')->count());
        $component->decreaseStockByAmount(0, 1, 55);
        $this->assertSame(5, $component->totalReceived);
        $this->assertSame(5, (int) DB::table('stocks')->where('warehouse_id', 2)->value('stock_in_hand'));
    }
}
