<?php

namespace App\Http\Livewire;

use App\Models\JktReceiving;
use App\Models\PackingLabel;
use App\Models\PackingLabelItem;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovementLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ProcessJktReceiving extends Component
{
    public $packingLabel;

    public $packingLabelId;

    public $packing_label_number = 'New';

    public $shipping_tracking_number = '-';

    public $logistics_name = 'Jkt';

    public $remarks = '';

    public $shipping_price = 0;

    public $stockUpc = '';

    protected $items = [];

    protected bool $itemsLoaded = false;

    public $itemsPage = 1;

    public $products; // Holds available products to be added.

    public $isEditing = false;

    public $totalQty = 0;

    public $totalReceived = 0;

    public $totalBox = 0;

    public $itemSearch = '';

    public function mount($packingLabelId = null)
    {
        if ($packingLabelId) {
            $this->isEditing = true;
            $this->packingLabel = PackingLabel::findOrFail($packingLabelId);
            $this->packingLabelId = $this->packingLabel->id;
            $this->packing_label_number = $this->packingLabel->packing_label_number;
            $this->shipping_tracking_number = $this->packingLabel->shipping_tracking_number;
            $this->logistics_name = $this->packingLabel->logistics_name;
            $this->remarks = $this->packingLabel->remarks ?? '';
            $this->shipping_price = $this->packingLabel->shipping_price;
            $this->syncItemsFromJktReceiving(true);
            $this->refreshItemsFromDatabase();
        } else {
            $this->packingLabel = new PackingLabel();
        }
    }

    public function updatedStockUpc($value)
    {
        $productQuery = Product::whereNotNull('upc')
            ->where('upc', '!=', '')
            ->where('is_active', true);

        $packingLabel = $this->packingLabelId
            ? PackingLabel::find($this->packingLabelId)
            : null;

        if ($this->packingLabelId && ! $packingLabel) {
            $this->products = collect();
            $this->emit('playNotFoundSound');

            return;
        }

        $product = (clone $productQuery)->where('upc', $value)->first();

        if ($product) {
            $this->products = collect();
            $this->addStock($product->id);

            return;
        }

        $this->products = (clone $productQuery)
            ->with(['category', 'brand'])
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->stockUpc.'%')
                    ->orWhere('upc', 'like', '%'.$this->stockUpc.'%')
                    ->orWhere('internal_barcode', 'like', '%'.$this->stockUpc.'%');
            })->take(15)->get();

        // Handle the case where the product with the given UPC is not found.
        // You can display an error message or take appropriate action.
        // session()->flash('error_message', 'Tidak ada product dengan id ini');
        //$this->stockUpc = ''; // Reset the input field.
        $this->emit('playNotFoundSound');
    }

    public function render()
    {
        if (! $this->itemsLoaded && $this->packingLabelId) {
            $this->refreshItemsFromDatabase();
        }

        return view('livewire.process-jkt-receiving', ['items' => $this->items]);
    }

    public function updatedItemSearch()
    {
        $this->itemsPage = 1;
    }

    public function changeItemsPage($page)
    {
        $this->itemsPage = max(1, (int) $page);
    }

    public function getVisibleItemsProperty()
    {
        $filtered = $this->getFilteredItemsProperty();
        $lastPage = max(1, (int) ceil(count($filtered) / 50));
        $this->itemsPage = min(max(1, (int) $this->itemsPage), $lastPage);

        return array_slice($filtered, ($this->itemsPage - 1) * 50, 50, true);
    }

    public function getFilteredItemsProperty()
    {
        if (trim($this->itemSearch) === '') {
            return $this->items;
        }

        $keyword = mb_strtolower(trim($this->itemSearch));

        return array_filter($this->items, function ($item) use ($keyword) {
            return str_contains(mb_strtolower((string) ($item['upc'] ?? '')), $keyword)
                || str_contains(mb_strtolower((string) ($item['name'] ?? '')), $keyword)
                || str_contains(mb_strtolower((string) ($item['brand'] ?? '')), $keyword)
                || str_contains(mb_strtolower((string) ($item['category'] ?? '')), $keyword)
                || str_contains(mb_strtolower((string) ($item['color'] ?? '')), $keyword)
                || str_contains(mb_strtolower((string) ($item['size'] ?? '')), $keyword);
        });
    }

    public function populateItems($items)
    {
        $this->itemsLoaded = true;
        $this->items = [];
        $this->totalQty = 0;
        $this->totalReceived = 0;
        $this->totalBox = 0;
        $uniqueBoxes = [];
        $receivingCounts = $this->getReceivingCountsByItemId();

        if ($items instanceof Collection) {
            $items->loadMissing(['product.category', 'product.brand']);
        }

        foreach ($items as $item) {
            $product = $item->product;
            if ($product) {
                $receivedCount = (int) ($receivingCounts[$item->id] ?? 0);
                $this->items[] = [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'upc' => $product->upc ?: $item->product_upc,
                    'category' => optional($product->category)->name ?? '-',
                    'brand' => optional($product->brand)->name ?? '-',
                    'name' => $product->name,
                    'size' => $product->size,
                    'color' => $product->color,
                    'box' => $item->box,
                    'quantity' => $item->quantity,
                    'stock_received' => $receivedCount,
                ];
                $this->totalQty += $item->quantity;
                $this->totalReceived += $receivedCount;

                if ($item->box !== null && $item->box !== '') {
                    $uniqueBoxes[(string) $item->box] = true;
                }
            }
        }

        $this->totalBox = count($uniqueBoxes);
    }

    private function syncItemsFromJktReceiving(bool $repairOrphans = false)
    {
        if (! $this->packingLabelId) {
            return;
        }

        // Legacy link repair is only needed on opening the receiving, not on every scan.
        $itemsQuery = PackingLabelItem::where('packing_label_id', $this->packingLabelId);
        if (! $repairOrphans) {
            $itemsQuery->whereRaw('COALESCE(stock_received, 0) <> (SELECT COUNT(*) FROM jkt_receiving WHERE jkt_receiving.packing_label_id = packing_label_items.packing_label_id AND jkt_receiving.packing_label_item_id = packing_label_items.id)');
        }
        $items = $itemsQuery
            ->with('product')
            ->get();
        if (! $repairOrphans && $items->isEmpty()) {
            return;
        }

        if ($repairOrphans) {
            $validItemIds = $items->pluck('id')->all();

            // Repair only orphaned links. Valid links must stay attached to their original box/item.
            $orphanedReceivings = JktReceiving::where('packing_label_id', $this->packingLabelId)
                ->when(! empty($validItemIds), function ($query) use ($validItemIds) {
                    $query->where(function ($query) use ($validItemIds) {
                        $query->whereNull('packing_label_item_id')
                            ->orWhereNotIn('packing_label_item_id', $validItemIds);
                    });
                }, fn ($query) => $query->whereNull('packing_label_item_id'))
                ->get()
                ->groupBy('product_id');

            foreach ($orphanedReceivings as $productId => $receivings) {
                $targetItem = $items->where('product_id', (int) $productId)->sortBy('id')->first();

                if ($targetItem) {
                    JktReceiving::whereIn('id', $receivings->pluck('id'))->update([
                        'packing_label_item_id' => $targetItem->id,
                        'updated_by' => Auth::user()->merchant_id,
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        $receivedCounts = $this->getReceivingCountsByItemId();

        foreach ($items as $item) {
            $product = $item->product;
            $item->product_name = $product?->name ?? $item->product_name;
            $item->product_upc = $product?->upc ?? $item->product_upc;
            $item->stock_received = (int) ($receivedCounts[$item->id] ?? 0);
            $item->updated_by = Auth::user()->merchant_id;

            if ($item->isDirty()) {
                $item->save();
            }
        }
    }

    private function refreshItemsFromDatabase()
    {
        if (! $this->packingLabelId) {
            return;
        }

        if (! $this->packingLabel || ! $this->packingLabel->exists || (int) $this->packingLabel->id !== (int) $this->packingLabelId) {
            $this->packingLabel = PackingLabel::findOrFail($this->packingLabelId);
        } else {
            $this->packingLabel->refresh();
        }

        $this->packingLabel->load([
            'packingLabelItems' => function ($query) {
                $query->with(['product.category', 'product.brand'])->orderByDesc('id');
            },
        ]);

        $this->populateItems($this->packingLabel->packingLabelItems);
        $this->packingLabel->unsetRelation('packingLabelItems');
    }

    private function getReceivingCountsByItemId(): array
    {
        if (! $this->packingLabelId) {
            return [];
        }

        return JktReceiving::query()
            ->where('packing_label_id', $this->packingLabelId)
            ->whereNotNull('packing_label_item_id')
            ->selectRaw('packing_label_item_id, COUNT(*) as total_received')
            ->groupBy('packing_label_item_id')
            ->pluck('total_received', 'packing_label_item_id')
            ->map(fn ($count) => (int) $count)
            ->all();
    }

    private function getReceivedCountForItem($itemId): int
    {
        if (! $this->packingLabelId) {
            return 0;
        }

        return (int) JktReceiving::where('packing_label_id', $this->packingLabelId)
            ->where('packing_label_item_id', $itemId)
            ->count();
    }

    public function cleanJsonString($jsonString)
    {
        // Trim any leading or trailing whitespace
        $jsonString = trim($jsonString);

        // Remove any invalid control characters (non-printable characters)
        $jsonString = preg_replace('/[[:cntrl:]]/', '', $jsonString);

        // Now fix cases where there are double quotes inside the values (for instance in 11"")
        // This targets double quotes that appear consecutively
        $jsonString = preg_replace('/([a-zA-Z0-9\s])"{2}/', '$1\"', $jsonString);

        return $jsonString;
    }

    public function updateStockInput($index, $itemId, $newValue)
    {
        $newValue = max(0, (int) $newValue);

        try {
            DB::transaction(function () use ($itemId, $newValue) {
                $item = PackingLabelItem::where('packing_label_id', $this->packingLabelId)
                    ->lockForUpdate()
                    ->findOrFail($itemId);
                $product = $item->product;
                $currentValue = JktReceiving::where('packing_label_id', $this->packingLabelId)
                    ->where('packing_label_item_id', $itemId)
                    ->lockForUpdate()
                    ->get(['id'])
                    ->count();
                $difference = $newValue - $currentValue;

                if ($difference === 0) {
                    return;
                }

                if ($difference > 0 && (int) $item->quantity <= 0) {
                    throw new \RuntimeException('Cannot receive an item with zero packing label quantity.');
                }

                if ($item->packingLabel?->jkt_stock) {
                    $item->quantity = $newValue;
                    $item->save();
                }

                $this->updateStock($item, $product, $difference);

                $this->logReceivingBatch($item, $product, abs($difference), $difference < 0);
            });
        } catch (\RuntimeException $exception) {
            session()->flash('error_message', 'Unable to update the quantity. Please try again.');
        }

        $this->syncItemsFromJktReceiving();
        $this->refreshItemsFromDatabase();
    }

    public function increaseStockByAmount($index, $itemId, $amount)
    {
        $amount = max(0, (int) $amount);
        $packingLabelItem = PackingLabelItem::where('packing_label_id', $this->packingLabelId)->find($itemId);

        if ($packingLabelItem && $amount > 0 && (int) $packingLabelItem->quantity > 0) {
            $product = $packingLabelItem->product;

            DB::transaction(function () use ($itemId, $amount) {
                $item = PackingLabelItem::where('packing_label_id', $this->packingLabelId)
                    ->lockForUpdate()
                    ->findOrFail($itemId);
                $product = $item->product;
                $this->updateStock($item, $product, $amount);

                $this->logReceivingBatch($item, $product, $amount);
            });

            $this->syncItemsFromJktReceiving();
            $this->refreshItemsFromDatabase();

            session()->flash('success_message', "Increased stock for product {$product->name} by {$amount}.");
            $this->emit('playSuccessSound');
        } elseif ($packingLabelItem && (int) $packingLabelItem->quantity <= 0) {
            session()->flash('error_message', 'Cannot receive an item with zero packing label quantity.');
        }
    }

    public function decreaseStockByAmount($index, $itemId, $amount)
    {
        $amount = max(0, (int) $amount);
        $packingLabelItem = PackingLabelItem::where('packing_label_id', $this->packingLabelId)->find($itemId);

        if ($packingLabelItem && $amount > 0 && $this->getReceivedCountForItem($itemId) >= $amount) {
            $product = $packingLabelItem->product;

            try {
                DB::transaction(function () use ($itemId, $amount) {
                    $item = PackingLabelItem::where('packing_label_id', $this->packingLabelId)
                        ->lockForUpdate()
                        ->findOrFail($itemId);
                    $product = $item->product;
                    $available = JktReceiving::where('packing_label_id', $this->packingLabelId)
                        ->where('packing_label_item_id', $itemId)
                        ->lockForUpdate()
                        ->get(['id'])
                        ->count();

                    if ($available < $amount) {
                        throw new \RuntimeException('The received quantity changed. Please try again.');
                    }

                    $this->updateStock($item, $product, -$amount);

                    $this->logReceivingBatch($item, $product, $amount, true);
                });
            } catch (\RuntimeException $exception) {
                $this->syncItemsFromJktReceiving();
                $this->refreshItemsFromDatabase();
                session()->flash('error_message', $exception->getMessage());

                return;
            }

            $this->syncItemsFromJktReceiving();
            $this->refreshItemsFromDatabase();

            session()->flash('success_message', "Decreased stock for product {$product->name} by {$amount}.");
        } else {
            $productName = optional($packingLabelItem?->product)->name ?? 'this product';
            session()->flash('error_message', "Unable to decrease stock. Not enough stock received for product {$productName}.");
        }
    }

    public function addStock($id)
    {
        $product = Product::find($id);

        if (! $product) {
            return;
        }

        if (! $this->packingLabelId) {
            DB::transaction(function () use ($product) {
                $this->ensureManualPackingLabelExists();
                $this->addManualReceivingStock($this->packingLabel, $product);
            });

            return;
        }

        $packingLabel = PackingLabel::find($this->packingLabelId);

        if ($packingLabel && $packingLabel->jkt_stock) {
            $this->addManualReceivingStock($packingLabel, $product);

            return;
        }

        try {
            DB::transaction(function () use ($product) {
                $item = $this->findOrCreateReceivablePackingLabelItem($product);
                $item = PackingLabelItem::where('packing_label_id', $this->packingLabelId)
                    ->lockForUpdate()
                    ->findOrFail($item->id);

                if ((int) $item->quantity <= 0) {
                    throw new \RuntimeException('Cannot receive an item with zero packing label quantity.');
                }

                $this->updateStock($item, $product, 1);
                $this->logReceiving($item, $product);
            });
        } catch (\RuntimeException $exception) {
            $this->stockUpc = '';
            session()->flash('error_message', $exception->getMessage());

            return;
        }

        // Update UI and flash success message
        $this->syncItemsFromJktReceiving();
        $this->refreshItemsFromDatabase();
        $this->stockUpc = '';
        session()->flash('success_message', 'Product '.$product->name.' with UPC: '.$product->upc.' is added to stock');
        $this->emit('playSuccessSound');
    }

    private function ensureManualPackingLabelExists(): void
    {
        if ($this->packingLabelId) {
            return;
        }

        $dateString = now()->format('Ymd');
        $baseLabel = 'JKT Stock '.$dateString;
        $labelNumber = $baseLabel;
        $counter = 1;

        while (PackingLabel::where('packing_label_number', $labelNumber)->exists()) {
            $labelNumber = $baseLabel.'-'.str_pad($counter, 2, '0', STR_PAD_LEFT);
            $counter++;
        }

        $this->packingLabel = PackingLabel::create([
            'packing_label_number' => $labelNumber,
            'jkt_stock' => true,
            'created_by' => Auth::user()->merchant_id,
            'updated_by' => Auth::user()->merchant_id,
        ]);
        $this->packingLabelId = $this->packingLabel->id;
        $this->packing_label_number = $this->packingLabel->packing_label_number;
    }

    private function addManualReceivingStock(PackingLabel $packingLabel, Product $product): void
    {
        DB::transaction(function () use ($packingLabel, $product) {
            $item = PackingLabelItem::where('packing_label_id', $packingLabel->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            if (! $item) {
                $item = PackingLabelItem::create([
                    'packing_label_id' => $packingLabel->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_upc' => $product->upc,
                    'quantity' => 0,
                    'box' => 1,
                    'jkt_received' => true,
                    'created_by' => Auth::user()->merchant_id,
                    'updated_by' => Auth::user()->merchant_id,
                ]);
            }

            $item->increment('quantity');
            $this->updateStock($item, $product, 1);
            $this->logReceiving($item, $product);
        });

        $this->syncItemsFromJktReceiving();
        $this->refreshItemsFromDatabase();
        $this->stockUpc = '';
        session()->flash('success_message', 'Product '.$product->name.' with UPC: '.$product->upc.' is added to stock');
        $this->emit('playSuccessSound');
    }

    public function increaseStock($index, $itemId)
    {
        $packingLabelItem = PackingLabelItem::where('packing_label_id', $this->packingLabelId)->find($itemId);

        if ($packingLabelItem && (int) $packingLabelItem->quantity > 0) {
            $product = $packingLabelItem->product;
            DB::transaction(function () use ($itemId) {
                $item = PackingLabelItem::where('packing_label_id', $this->packingLabelId)
                    ->lockForUpdate()
                    ->findOrFail($itemId);
                $product = $item->product;
                if ($item->packingLabel?->jkt_stock) {
                    $item->increment('quantity');
                }
                $this->updateStock($item, $product, 1);
                $this->logReceiving($item, $product);
            });
            $this->syncItemsFromJktReceiving();
            $this->refreshItemsFromDatabase();
            session()->flash('success_message', 'Product '.$product->name.' with UPC: '.$product->upc.' is added to stock');
        } elseif ($packingLabelItem) {
            session()->flash('error_message', 'Cannot receive an item with zero packing label quantity.');
        }
    }

    public function decreaseStock($index, $itemId)
    {
        $packingLabelItem = PackingLabelItem::where('packing_label_id', $this->packingLabelId)->find($itemId);

        if ($packingLabelItem && $this->getReceivedCountForItem($packingLabelItem->id) > 0) {
            $product = $packingLabelItem->product;

            try {
                DB::transaction(function () use ($itemId) {
                    $item = PackingLabelItem::where('packing_label_id', $this->packingLabelId)
                        ->lockForUpdate()
                        ->findOrFail($itemId);
                    $product = $item->product;
                    $receiving = JktReceiving::where('packing_label_id', $this->packingLabelId)
                        ->where('packing_label_item_id', $itemId)
                        ->lockForUpdate()
                        ->first();

                    if (! $receiving) {
                        throw new \RuntimeException('The received quantity changed. Please try again.');
                    }

                    if ($item->packingLabel?->jkt_stock && $item->quantity > 0) {
                        $item->decrement('quantity');
                    }

                    $this->updateStock($item, $product, -1);
                    $this->logReceiving($item, $product, true);
                });
            } catch (\RuntimeException $exception) {
                $this->syncItemsFromJktReceiving();
                $this->refreshItemsFromDatabase();
                session()->flash('error_message', $exception->getMessage());

                return;
            }
            $this->syncItemsFromJktReceiving();
            $this->refreshItemsFromDatabase();

            session()->flash('success_message', 'Product '.$product->name.' with UPC: '.$product->upc.' is removed from stock');
        }
    }

    /**
     * Find a receivable item, or append a missing product to the packing label.
     */
    private function findOrCreateReceivablePackingLabelItem($product)
    {
        $items = PackingLabelItem::where('packing_label_id', $this->packingLabelId)
            ->where('product_id', $product->id)
            ->orderBy('id')
            ->get();

        // Allocate repeated products to the first packing-label row that is not complete yet.
        $item = $items->where('quantity', '>', 0)->first(function ($candidate) {
            return $this->getReceivedCountForItem($candidate->id) < (int) $candidate->quantity;
        }) ?? $items->where('quantity', '>', 0)->last();

        if ($item) {
            return $item;
        }

        $item = $items->last();

        if ($item) {
            $item->quantity = 1;
            $item->updated_by = Auth::user()->merchant_id;
            $item->save();

            return $item;
        }

        $lastBox = PackingLabelItem::where('packing_label_id', $this->packingLabelId)->max('box');

        return PackingLabelItem::create([
            'packing_label_id' => $this->packingLabelId,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_upc' => $product->upc,
            'quantity' => 1,
            'box' => $lastBox ?: 1,
            'jkt_received' => true,
            'created_by' => Auth::user()->merchant_id,
            'updated_by' => Auth::user()->merchant_id,
        ]);
    }

    /**
     * Update stock in transit and JKT stock.
     */
    private function updateStock($item, $product, $quantity)
    {
        // Update stock_received
        $item->increment('stock_received', $quantity);

        // Update stock in transit
        $stockSenderRecord = Stock::firstOrCreate(
            ['product_id' => $product->id, 'warehouse_id' => 1],
            ['stock_in_transit' => 0, 'created_by' => Auth::user()->merchant_id]
        );
        $stockSender = Stock::lockForUpdate()->findOrFail($stockSenderRecord->id);
        $stockSender->stock_in_transit = $quantity > 0
            ? max(0, $stockSender->stock_in_transit - $quantity)
            : $stockSender->stock_in_transit - $quantity;
        $stockSender->updated_by = Auth::user()->merchant_id;
        $stockSender->save();

        // Update JKT stock
        $stockReceiverRecord = Stock::firstOrCreate(
            ['product_id' => $product->id, 'warehouse_id' => 2],
            ['stock_in_hand' => 0, 'created_by' => Auth::user()->merchant_id]
        );
        $stockReceiver = Stock::lockForUpdate()->findOrFail($stockReceiverRecord->id);
        $stockReceiver->stock_in_hand += $quantity;
        $stockReceiver->updated_by = Auth::user()->merchant_id;
        $stockReceiver->save();

    }

    /**
     * Log receiving or cancel receiving.
     */
    private function logReceivingBatch($item, $product, int $amount, bool $isCancel = false): void
    {
        if ($amount <= 0) {
            return;
        }
        if ($amount === 1) {
            $this->logReceiving($item, $product, $isCancel);

            return;
        }
        if ((int) $item->packing_label_id !== (int) $this->packingLabelId
            || (int) $item->product_id !== (int) $product->id
            || (! $isCancel && (int) $item->quantity <= 0)
            || ! PackingLabel::whereKey($this->packingLabelId)->exists()) {
            throw new \RuntimeException('The product is not valid for this packing label.');
        }

        $actor = Auth::user()->merchant_id;
        $timestamp = now();
        $receiving = [
            'packing_label_id' => $this->packingLabelId,
            'packing_label_item_id' => $item->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_upc' => $product->upc,
            'received_at' => $timestamp,
            'received_by' => $actor,
            'created_by' => $actor,
            'updated_by' => $actor,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];
        $movement = [
            'warehouse_id' => $isCancel ? 2 : 1,
            'destination_warehouse_id' => 2,
            'product_id' => $product->id,
            'quantity' => 1,
            'status' => $isCancel ? 'canceled' : 'received',
            'remarks' => ($isCancel ? 'Canceled receiving' : 'Received').' 1pcs quantity of '.$product->name.' from US warehouse to JKT Warehouse',
            'created_by' => $actor,
            'updated_by' => $actor,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];

        // Keep one record per unit, with bounded memory and statements per chunk.
        for ($remaining = $amount; $remaining > 0; $remaining -= $size) {
            $size = min(50, $remaining);
            if ($isCancel) {
                $ids = JktReceiving::where('packing_label_id', $this->packingLabelId)
                    ->where('packing_label_item_id', $item->id)
                    ->where('product_id', $product->id)
                    ->orderByDesc('created_at')->orderByDesc('id')
                    ->limit($size)->lockForUpdate()->pluck('id');
                if ($ids->count() !== $size) {
                    throw new \RuntimeException('The received quantity changed. Please try again.');
                }
                JktReceiving::whereIn('id', $ids)->delete();
            } else {
                JktReceiving::insert(array_fill(0, $size, $receiving));
            }
            StockMovementLog::insert(array_fill(0, $size, $movement));
        }
    }

    private function logReceiving($item, $product, $isCancel = false)
    {
        if ($isCancel) {
            $jktReceiving = JktReceiving::where('packing_label_item_id', $item->id)
                ->where('product_id', $product->id)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($jktReceiving) {
                $jktReceiving->delete();
            }
        } else {
            if ((int) $item->packing_label_id !== (int) $this->packingLabelId
                || (int) $item->product_id !== (int) $product->id
                || (int) $item->quantity <= 0
                || ! PackingLabel::whereKey($this->packingLabelId)->exists()) {
                throw new \RuntimeException('The product is not valid for this packing label.');
            }

            JktReceiving::create([
                'packing_label_id' => $this->packingLabelId,
                'packing_label_item_id' => $item->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_upc' => $product->upc,
                'received_at' => now(),
                'received_by' => Auth::user()->merchant_id,
                'created_by' => Auth::user()->merchant_id,
                'updated_by' => Auth::user()->merchant_id,
            ]);
        }

        StockMovementLog::create([
            'warehouse_id' => $isCancel ? 2 : 1,
            'destination_warehouse_id' => $isCancel ? 2 : 2,
            'product_id' => $product->id,
            'quantity' => 1,
            'status' => $isCancel ? 'canceled' : 'received',
            'remarks' => ($isCancel ? 'Canceled receiving' : 'Received').' 1pcs quantity of '.$product->name.' from US warehouse to JKT Warehouse',
            'created_by' => Auth::user()->merchant_id,
            'updated_by' => Auth::user()->merchant_id,
        ]);

    }

    /**
     * Update the item in the view.
     */
    private function updateItemView($item, $index = null)
    {
        $this->syncItemsFromJktReceiving();
        $this->refreshItemsFromDatabase();
    }

    public function markAsDone()
    {
        $this->packingLabel = PackingLabel::find($this->packingLabelId);
        $this->packingLabel->remarks = $this->remarks;
        $this->packingLabel->is_received = true;
        $this->packingLabel->updated_by = Auth::user()->merchant_id;
        $this->packingLabel->save();

        redirect('/jkt-receivings');
    }

    public function saveRemarks()
    {
        if (! $this->packingLabelId) {
            return;
        }

        $this->packingLabel = PackingLabel::find($this->packingLabelId);
        $this->packingLabel->remarks = $this->remarks;
        $this->packingLabel->updated_by = Auth::user()->merchant_id;
        $this->packingLabel->save();

        $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Note saved successfully.']);
    }
}
