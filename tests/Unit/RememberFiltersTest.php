<?php

namespace Tests\Unit;

use App\Http\Livewire\ProductList;
use App\Http\Livewire\SalesOrderList;
use App\Http\Livewire\StockList;
use App\Support\RemembersFilters;
use Tests\TestCase;

class RememberFiltersTest extends TestCase
{
    public function test_stock_list_exposes_only_filter_and_sort_state(): void
    {
        $component = new StockList();
        $query = $component->getQueryString();

        $this->assertSame('', $query['search']['except']);
        $this->assertSame('', $query['categoryId']['except']);
        $this->assertSame('', $query['brandId']['except']);
        $this->assertFalse($query['hideZeroStock']['except']);
        $this->assertSame('product_id', $query['sortBy']['except']);
        $this->assertSame('desc', $query['sortDirection']['except']);
        $this->assertArrayNotHasKey('stocks', $query);
        $this->assertArrayNotHasKey('totalUsStock', $query);
    }

    public function test_product_list_does_not_expose_editing_or_form_data(): void
    {
        $query = (new ProductList())->getQueryString();

        foreach (['search', 'eventId', 'receivingEventId', 'brandId', 'categoryId',
            'showInactive', 'onlyEmptyUpc', 'onlyHaveUpc', 'onlyEmptyPriceTag'] as $filter) {
            $this->assertArrayHasKey($filter, $query);
        }
        foreach (['upcs', 'editedNotes', 'editedPrice', 'accordionOpen', 'products'] as $privateState) {
            $this->assertArrayNotHasKey($privateState, $query);
        }
    }

    public function test_defaults_are_stable_after_user_changes_values(): void
    {
        $component = new SalesOrderList();
        $component->search = 'SO-123';
        $component->status = 'paid';
        $component->sortDirection = 'asc';
        $query = $component->getQueryString();

        $this->assertSame('', $query['search']['except']);
        $this->assertNull($query['status']['except']);
        $this->assertSame('desc', $query['sortDirection']['except']);
    }

    public function test_all_list_and_report_components_use_filter_history_trait(): void
    {
        $directory = dirname(__DIR__, 2).'/app/Http/Livewire';
        foreach (glob($directory.'/*.php') as $file) {
            $source = file_get_contents($file);
            if (! preg_match('/public \$(search|startDate|endDate|eventId|categoryId|brandId)/', $source)) {
                continue;
            }
            if (preg_match('/class (Create|Confirm|Update|CogsInput|EventForm|Dashboard)/', $source)) {
                continue;
            }
            $this->assertStringContainsString(RemembersFilters::class, $source, basename($file));
        }
    }
}
