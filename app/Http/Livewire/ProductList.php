<?php

namespace App\Http\Livewire;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Event;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ProductList extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $search = '';

    public $sortBy = 'brand'; // Default sorting column

    public $sortDirection = 'asc'; // Default sorting direction

    public $showInactive = false;

    public $onlyEmptyUpc = false;

    public $onlyHaveUpc = false;

    public $onlyEmptyPriceTag = false;

    public $editingProductUpc = false;

    public $editingNotesId = null;

    public $editedNotes = '';

    public $editingPriceTagId = null;

    public $editingPriceId = null;

    public $editedPriceTag = 0;

    public $editedPrice = 0;

    public $upcs = [];

    public $eventId = '';

    public $brandId = '';

    public $categoryId = '';

    public $receivingEventId = '';

    public $accordionOpen = [];

    public $sortingPreferences = [];

    protected $products;

    public $events;

    public $brands;

    public $categories;

    public $users;

    public $grand_total_quantity = 0;

    public $grand_total_received = 0;

    public $grand_order_delta = 0;

    public $grand_total_order_delta = 0;

    protected $listeners = [
        'toggleProduct' => 'toggleProductFunction',
        'deleteProduct' => 'deleteProductFunction',
    ];

    public function changeSorting($productId, $criteria)
    {
        // Check if the criteria is already set and toggle the direction
        if (isset($this->sortingPreferences[$productId]) && $this->sortingPreferences[$productId]['criteria'] === $criteria) {
            $this->sortingPreferences[$productId]['direction'] = $this->sortingPreferences[$productId]['direction'] === 'asc' ? 'desc' : 'asc';
        } else {
            // Set the new criteria and default to ascending direction
            $this->sortingPreferences[$productId] = [
                'criteria' => $criteria,
                'direction' => 'asc',
            ];
        }
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function toggleAccordion($productId)
    {
        if (isset($this->accordionOpen[$productId])) {
            unset($this->accordionOpen[$productId]);
        } else {
            $this->accordionOpen[$productId] = true;
        }
    }

    public function render()
    {
        $this->products = $this->getData();

        return view('livewire.product-list', ['products' => $this->products, 'events' => $this->events, 'brands' => $this->brands, 'users' => $this->users]);
    }

    public function getData()
    {

        $eventId = $this->eventId;
        $brandId = $this->brandId;
        $categoryId = $this->categoryId;
        $receivingEventId = $this->receivingEventId;

        // Subquery for total orders
        $totalOrdersSub = DB::table('sales_order_items')
            ->selectRaw('product_id, SUM(quantity) as total_quantity')
            ->join('sales_orders', 'sales_orders.id', '=', 'sales_order_items.sales_order_id')
            ->where('sales_orders.is_shipped', false)
            ->where('sales_orders.is_canceled', false)
            ->where('sales_order_items.is_canceled', false)
            ->when($eventId, function ($query, $eventId) {
                return $query->where('sales_orders.event_id', $eventId);
            })
            ->groupBy('product_id');

        // ->when($brandId, function ($query, $brandId) {
        //     return $query->where('sales_orders.event_id', $brandId);
        // })

        // Subquery for stock in hand
        $stocksSub = DB::table('stocks')
            ->selectRaw('product_id, SUM(stock_in_hand) + SUM(stock_in_transit) as total_stock')
            ->where('warehouse_id', 1) // Assuming 1 is the ID for US warehouse
            ->groupBy('product_id');

        // Subquery for US receiving
        $usReceivingSub = DB::table('purchase_order_items')
            ->selectRaw('purchase_order_items.product_id, SUM(purchase_order_items.quantity) as total_received')
            ->join('purchase_orders', 'purchase_orders.id', '=', 'purchase_order_items.purchase_order_id')
            ->whereNotNull('purchase_orders.event_id') // Ensure event_id is not null
            ->where('purchase_orders.is_published', true)
            ->when($this->eventId, function ($query) {
                return $query->where('purchase_orders.event_id', $this->eventId); // Filter by selected event_id if provided
            })
            ->groupBy('purchase_order_items.product_id');

        $query = Product::query()
            ->leftJoinSub($totalOrdersSub, 'total_orders', function ($join) {
                $join->on('products.id', '=', 'total_orders.product_id');
            })
            ->leftJoinSub($stocksSub, 'total_stocks', function ($join) {
                $join->on('products.id', '=', 'total_stocks.product_id');
            })
            ->leftJoinSub($usReceivingSub, 'us_receiving', function ($join) {
                $join->on('products.id', '=', 'us_receiving.product_id');
            })
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->select(
                'products.*',
                'categories.name as category_name',
                'brands.name as brand_name',
                'total_orders.total_quantity',
                // 'total_stocks.total_stock',
                'us_receiving.total_received',
            )
            // ->addSelect(DB::raw('IFNULL(total_stocks.total_stock, 0) - IFNULL(total_orders.total_quantity, 0) as order_delta_old'))
            ->addSelect(DB::raw('IFNULL(us_receiving.total_received, 0) - IFNULL(total_orders.total_quantity, 0) as order_delta'))
            ->where(function ($query) {
                $searchTerm = strtolower($this->search);
                $query->whereRaw('LOWER(products.name) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(products.barcode) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(products.upc) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(products.internal_barcode) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(products.remarks) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(categories.name) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(brands.name) like ?', ['%'.$searchTerm.'%']);
            })
            ->when($this->showInactive, function ($query) {
                return $query->where('is_active', false);
            })
            ->when(! $this->showInactive, function ($query) {
                return $query->where('is_active', true);
            })
            ->when($this->brandId, function ($query) {
                return $query->where('brand_id', $this->brandId);
            })
            ->when($this->categoryId, function ($query) {
                return $query->where('category_id', $this->categoryId);
            })
            ->when($this->eventId, function ($query) {
                $query->whereHas('salesOrderItems', function ($subQuery) {
                    $subQuery->whereHas('salesOrder', function ($innerSubQuery) {
                        $innerSubQuery->where('event_id', $this->eventId);
                    });
                });
            })
            ->when($this->receivingEventId, function ($query) {
                $query->whereHas('purchaseOrderItems', function ($subQuery) {
                    $subQuery->whereHas('purchaseOrder', function ($innerSubQuery) {
                        $innerSubQuery->where('event_id', $this->receivingEventId);
                    });
                });
                // dd( $query->toSql() );
            });
        // ->when($this->userId, function ($query) {
        //     $query->whereHas('salesOrderItems', function ($subQuery) {
        //         $subQuery->whereHas('salesOrder', function ($innerSubQuery) {
        //             $innerSubQuery->where('created_by', $this->userId);
        //         });
        //     });
        // });;
        if ($this->onlyEmptyUpc) {
            $query->whereNull('upc')->orWhere('upc', '');
        }
        if ($this->onlyHaveUpc) {
            $query->whereNotNull('upc')->orWhere('upc', '<>', '');
        }
        if ($this->onlyEmptyPriceTag) {
            $query->where('purchase_price', 0);
        }

        // Apply sorting
        if ($this->sortBy === 'total_order') {
            $query->orderBy('total_quantity', $this->sortDirection);
        } elseif ($this->sortBy === 'stock_in_hand') {
            $query->orderBy('total_stock', $this->sortDirection);
        } elseif ($this->sortBy === 'order_delta') {
            $query->orderBy('order_delta', $this->sortDirection);
            // } elseif ($this->sortBy === 'brand') {
            //     $query->orderBy('brands.name', $this->sortDirection);
            // } elseif ($this->sortBy === 'name') {
            //     $query->orderBy('name', $this->sortDirection);
            // } elseif ($this->sortBy === 'color') {
            //     $query->orderBy('color', $this->sortDirection);
            // } elseif ($this->sortBy === 'size') {
            //     $query->orderBy('size', $this->sortDirection);
            // } elseif ($this->sortBy === 'category') {
            //     $query->orderBy('categories.name', $this->sortDirection);
            // } elseif ($this->sortBy === 'upc') {
            //     $query->orderBy('upc', $this->sortDirection);
            // } elseif ($this->sortBy === 'price_ig') {
            //     $query->orderBy('price_ig', $this->sortDirection);
        }

        //default sorting
        $query->orderBy('brands.name', 'asc');
        $query->orderBy('name', 'asc');
        $query->orderBy('color', 'asc');
        $query->orderBy('size', 'asc');
        $query->orderBy('id', 'asc');
        $products = $query->paginate(config('settings.pagination'));

        foreach ($products as $product) {
            $this->upcs[$product->id] = $product->upc;
        }

        // Subquery for total orders
        $grandTotalOrdersSub = DB::table('sales_order_items')
            ->selectRaw('product_id, SUM(quantity) as total_quantity')
            ->join('sales_orders', 'sales_orders.id', '=', 'sales_order_items.sales_order_id')
            ->where('sales_orders.is_shipped', false)
            ->where('sales_orders.is_canceled', false)
            ->where('sales_order_items.is_canceled', false)
            ->when($eventId, function ($query, $eventId) {
                return $query->where('sales_orders.event_id', $eventId);
            })
            ->groupBy('product_id');

        // Subquery for US receiving
        $grandUSReceivingSub = DB::table('purchase_order_items')
            ->selectRaw('purchase_order_items.product_id, SUM(purchase_order_items.quantity) as total_received')
            ->join('purchase_orders', 'purchase_orders.id', '=', 'purchase_order_items.purchase_order_id')
            ->whereNotNull('purchase_orders.event_id') // Ensure event_id is not null
            ->where('purchase_orders.is_published', true)
            ->when($this->eventId, function ($query) {
                return $query->where('purchase_orders.event_id', $this->eventId); // Filter by selected event_id if provided
            })
            ->groupBy('purchase_order_items.product_id');

        $grandQuery = Product::query()
            ->leftJoinSub($grandTotalOrdersSub, 'total_orders', function ($join) {
                $join->on('products.id', '=', 'total_orders.product_id');
            })
            ->leftJoinSub($grandUSReceivingSub, 'us_receiving', function ($join) {
                $join->on('products.id', '=', 'us_receiving.product_id');
            })
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->select(
                DB::raw('sum(total_orders.total_quantity) as grand_total_quantity, sum(us_receiving.total_received) as grand_total_received'),
            )
            ->where(function ($query) {
                $searchTerm = strtolower($this->search);
                $query->whereRaw('LOWER(products.name) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(products.barcode) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(products.upc) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(products.internal_barcode) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(products.remarks) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(categories.name) like ?', ['%'.$searchTerm.'%'])
                    ->orWhereRaw('LOWER(brands.name) like ?', ['%'.$searchTerm.'%']);
            })
            ->when($this->showInactive, function ($query) {
                return $query->where('is_active', false);
            })
            ->when(! $this->showInactive, function ($query) {
                return $query->where('is_active', true);
            })
            ->when($this->brandId, function ($query) {
                return $query->where('brand_id', $this->brandId);
            })
            ->when($this->categoryId, function ($query) {
                return $query->where('category_id', $this->categoryId);
            })
            ->when($this->eventId, function ($query) {
                $query->whereHas('salesOrderItems', function ($subQuery) {
                    $subQuery->whereHas('salesOrder', function ($innerSubQuery) {
                        $innerSubQuery->where('event_id', $this->eventId);
                    });
                });
            })
            ->when($this->receivingEventId, function ($query) {
                $query->whereHas('purchaseOrderItems', function ($subQuery) {
                    $subQuery->whereHas('purchaseOrder', function ($innerSubQuery) {
                        $innerSubQuery->where('event_id', $this->receivingEventId);
                    });
                });
            });
        if ($this->onlyEmptyUpc) {
            $grandQuery->whereNull('upc')->orWhere('upc', '');
        }
        if ($this->onlyHaveUpc) {
            $grandQuery->whereNotNull('upc')->orWhere('upc', '<>', '');
        }
        if ($this->onlyEmptyPriceTag) {
            $grandQuery->where('purchase_price', 0);
        }

        $grandProducts = $grandQuery->first();

        $this->grand_total_quantity = $grandProducts->grand_total_quantity ?? 0;
        $this->grand_total_received = $grandProducts->grand_total_received ?? 0;
        //Feb 25 : From qty-received change to received-qty
        $this->grand_total_order_delta = $this->grand_total_received - $this->grand_total_quantity;

        /** @var EloquentCollection $openProducts */
        $openProducts = $products->getCollection()->filter(function ($product) {
            return ! empty($this->accordionOpen[$product->id]);
        });

        if ($openProducts->isNotEmpty()) {
            $openProducts->load([
                'salesOrderItems.salesOrder.event:id,name',
                'salesOrderItems.salesOrder.customer:id,name',
                'salesOrderItems.salesOrder.createdByUser:id,name',
            ]);
        }

        foreach ($openProducts as $product) {
            $preference = $this->sortingPreferences[$product->id] ?? ['criteria' => 'event_name', 'direction' => 'asc'];
            $criteria = $preference['criteria'];
            $direction = $preference['direction'];

            $product->salesOrderItems = $product->salesOrderItems->sortBy(function ($item) use ($criteria) {
                if ($criteria === 'event_name') {
                    return optional(optional($item->salesOrder)->event)->name ?? 'zzz';
                } elseif ($criteria === 'sales_order_number') {
                    return $item->salesOrder->sales_order_number ?? '999999';
                } elseif ($criteria === 'created_by') {
                    return $item->salesOrder->created_by ?? 'zzz';
                } else {
                    return $item->{$criteria} ?? '';
                }
            }, SORT_REGULAR, $direction !== 'asc');
            // Add more criteria as needed

        }

        return $products;
    }

    public function toggleProductFunction($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $isActive = ! $product->is_active;
            $product->update(['is_active' => $isActive]);
            $this->search = ''; // Reset search to refresh the product list
            if ($isActive) {
                $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Product is active.']);
            } else {
                $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Product is inactive.']);
            }
            $this->emit('refreshComponent');
        }
    }

    public function deleteProductFunction($productId)
    {
        $product = Product::find($productId);
        if ($product) {

            try {
                if ($product->delete()) {
                    $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Product is deleted.']);
                }
            } catch (\Exception $e) {
                $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => $e->getMessage()]);
            }

            $this->emit('refreshComponent');
        }
    }

    public function mount()
    {
        $this->events = Event::select('id', 'name', 'date')
            ->where('is_active', true)
            ->orderBy('date', 'desc')
            ->get();
        $this->brands = Brand::select('id', 'name')->orderBy('name')->get();
        $this->categories = Category::select('id', 'name')->orderBy('name')->get();
    }

    public function editProduct()
    {
        $this->editingProductUpc = ! $this->editingProductUpc;
        if ($this->editingProductUpc) {
            $this->emit('focusFirstUpc');
        }
    }

    public function updateUpc($productId)
    {
        $product = Product::find($productId);
        if ($product->upc !== $this->upcs[$productId]) {
            $existingProduct = Product::where('upc', $this->upcs[$productId])->first();

            if ($existingProduct && $existingProduct->id !== $productId) {
                // If the UPC exists in another product, show an error
                $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => 'UPC already exists in another product.']);
            } else {
                $product->upc = $this->upcs[$productId];
                try {
                    $product->updated_by = Auth::user()->id;
                    $product->save();
                } catch (\Exception $e) {
                    // Handle the error and display an appropriate message
                    $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => $e->getMessage()]);
                }

                $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Product is updated.']);
            }
        }
    }

    public function updatedEventId()
    {
        $this->products = $this->getData();
        // dd($this->products);
        // Reset to the first page whenever this method is called
        $this->resetPage();
    }

    public function updated($propertyName)
    {
        $resettableProperties = [
            'onlyEmptyUpc',
            'onlyHaveUpc',
            'showInactive',
            'onlyEmptyPriceTag',
            'search',
            'brandId',
        ];

        if (in_array($propertyName, $resettableProperties)) {
            $this->resetPage();
        }
    }

    public function editNotes($productId)
    {
        $this->editingNotesId = $productId;
        $this->editedNotes = Product::find($productId)->remarks;
    }

    public function updateNotes($productId)
    {
        $product = Product::find($productId);
        if ($product->remarks !== $this->editedNotes) {
            $product->remarks = $this->editedNotes;
            $product->updated_by = Auth::user()->id;
            $product->save();

            $this->editingNotesId = null;

            $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Product is updated.']);
        } else {
            $this->editingNotesId = null;
        }
    }

    public function editPriceTag($productId)
    {
        $this->editingPriceTagId = $productId;
        $this->editedPriceTag = Product::find($productId)->purchase_price;
    }

    public function updatePriceTag($productId)
    {
        $product = Product::find($productId);
        if ($product->purchase_price !== $this->editedPriceTag) {
            $product->purchase_price = $this->editedPriceTag;
            $product->updated_by = Auth::user()->id;
            $product->save();

            $this->editingPriceTagId = null;

            $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Product is updated with new price.']);
        } else {
            $this->editingPriceTagId = null;
        }
    }

    public function editPrice($productId)
    {
        $this->editingPriceId = $productId;
        $this->editedPrice = Product::find($productId)->price_ig;
    }

    public function updatePrice($productId)
    {
        $product = Product::find($productId);
        if ($product->price_ig !== $this->editedPrice) {
            $product->price_ig = $this->editedPrice;
            $product->updated_by = Auth::user()->id;
            $product->save();

            $this->editingPriceId = null;

            $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Product is updated with new selling price.']);
        } else {
            $this->editingPriceId = null;
        }
    }

    public function focusNext($currentElementId, $productId)
    {
        $products = $this->getData();
        $productIndex = $this->findProductIndexById($products, $productId);
        if ($productIndex !== false) {
            $nextProduct = $products->get($productIndex + 1);
            if ($nextProduct) {
                $nextElementId = 'upc_'.$nextProduct->id;
                $this->emit('focusNext', $nextElementId);
            }
        }
    }

    private function findProductIndexById($products, $productId)
    {
        return $products->search(function ($product) use ($productId) {
            return $product->id === $productId;
        });
    }
}
