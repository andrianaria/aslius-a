<?php

namespace App\Support;

trait RemembersFilters
{
    /**
     * Keep list/report state in the URL so refresh and browser history restore it.
     */
    public function queryStringRemembersFilters(): array
    {
        $allowed = [
            'search', 'startDate', 'endDate', 'dateFilter', 'pullingStockDate',
            'eventId', 'event_id', 'receivingEventId', 'categoryId', 'brandId',
            'customerId', 'productId', 'userId', 'selectedProduct', 'status',
            'salesType', 'paymentType', 'reportType', 'warehouseId',
            'showInactive', 'onlyEmptyUpc', 'onlyHaveUpc', 'onlyEmptyPriceTag',
            'hideZeroStock', 'sortBy', 'sortDirection',
        ];

        $publicProperties = array_keys(get_object_vars($this));
        $defaults = (new \ReflectionClass($this))->getDefaultProperties();

        return collect($allowed)
            ->filter(fn ($property) => in_array($property, $publicProperties, true))
            ->mapWithKeys(fn ($property) => [$property => ['except' => $defaults[$property] ?? null]])
            ->all();
    }
}
