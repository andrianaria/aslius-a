<?php

namespace App\Http\Livewire;

use App\Models\Event;
use App\Models\Payment;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\SalesRefund;
use App\Models\SalesType;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class SalesOrderList extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $name;

    public $date;

    public $merchant_id;

    public $isEditing = false;

    public $currentPage = 1;

    public $startDate;

    public $endDate;

    public $status;

    public $salesType;

    protected $orders;

    public $event_id;

    public $userId;

    public $users;

    public $events;

    public $salesTypes;

    public $search = '';

    public $sortBy = 'id'; // Default sorting column

    public $sortDirection = 'desc'; // Default sorting direction

    public $editingNotesId = null;

    public $editedNotes = '';

    public $accordionOpen = [];

    public $sortingPreferences = [];

    public function mount($event_id = null)
    {
        if ($event_id) {
            $this->event_id = $event_id;
        }
        // $this->userId = auth()->user()->id;      //gak jadi default user id login, diminta all
        $this->users = User::all();
        $this->events = Event::where('is_active', true)->orderBy('date', 'desc')->get();
        $this->salesTypes = SalesType::all();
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

    public function render()
    {
        $this->getData();

        return view('livewire.sales-order-list', [
            'orders' => $this->orders,
            'salesTypes' => $this->salesTypes,
            'users' => $this->users,
            'events' => $this->events,
        ]);
    }

    public function applyFilters()
    {
        $this->getData();
    }

    public function editNotes($itemId)
    {
        $this->editingNotesId = $itemId;
        $this->editedNotes = SalesOrderItem::find($itemId)->notes;
    }

    public function updateNotes($itemId)
    {
        $item = SalesOrderItem::find($itemId);
        if ($item->notes !== $this->editedNotes) {
            $item->notes = $this->editedNotes;
            $item->updated_by = Auth::user()->id;
            $item->save();

            $this->editingNotesId = null;

            $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Order Item notes is updated.']);
        } else {
            $this->editingNotesId = null;
        }
    }

    public function getData()
    {
        $query = SalesOrder::with('customer', 'event', 'salesType')
            ->withSum('salesOrderItems', 'quantity')
            ->addSelect([
                'downPaymentAmount' => Payment::select('amount')
                    ->whereColumn('sales_order_id', 'sales_orders.id')
                    ->orderBy('payment_date', 'asc')
                    ->limit(1),
                'downPaymentDate' => Payment::select('payment_date')
                    ->whereColumn('sales_order_id', 'sales_orders.id')
                    ->orderBy('payment_date', 'asc')
                    ->limit(1),
                'downPaymentAccountName' => Payment::select('account_name')
                    ->whereColumn('sales_order_id', 'sales_orders.id')
                    ->orderBy('payment_date', 'asc')
                    ->limit(1),
                'downPaymentConfirmed' => Payment::select('is_confirmed')
                    ->whereColumn('sales_order_id', 'sales_orders.id')
                    ->orderBy('payment_date', 'asc')
                    ->limit(1),
                'isRefunded' => SalesRefund::select('is_refunded')
                    ->whereColumn('sales_order_id', 'sales_orders.id')
                    ->orderBy('refunded_at', 'asc')
                    ->limit(1),
            ]);
        // Apply date filters
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        if ($this->event_id) {
            $query->where('event_id', $this->event_id);
        }
        if ($this->userId) {
            $query->where('created_by', $this->userId);
        }

        // Apply status filter
        if ($this->status) {
            if ($this->status === 'paid') {
                $query->where('is_paid', true);
            } elseif ($this->status === 'partial') {
                $query->where('is_paid', false)
                    ->where('is_canceled', false)
                    ->whereHas('payments');
            } elseif ($this->status === 'partialNotConfirmed') {
                $query->where('is_paid', false)
                    ->where('is_canceled', false)
                    ->whereHas('payments')
                    ->having('downPaymentConfirmed', '=', false);
            } elseif ($this->status === 'unpaid') {
                $query->where('is_paid', false)
                    ->where('is_canceled', false)
                    ->whereDoesntHave('payments');
            } elseif ($this->status === 'cancelled') {
                $query->where('is_canceled', true);
            } elseif ($this->status === 'installmentDue') {
                $query->where('is_paid', false)
                    ->where('is_canceled', false)
                    ->where('is_installment', true)
                    ->whereDate('due_date', '<', now()); // Add condition for due_date > today's date
            } elseif ($this->status === 'allPulled') {
                $query->whereDoesntHave('salesOrderItems', function ($subQuery) {
                    $subQuery->where('is_fulfilled', false);
                });
            } elseif ($this->status === 'pulledButNotPrinted') {
                $query->whereDoesntHave('salesOrderItems', function ($subQuery) {
                    $subQuery->where('is_fulfilled', false);
                })->where('is_printed', false);
            } elseif ($this->status === 'pulledAndPrinted') {
                $query->whereDoesntHave('salesOrderItems', function ($subQuery) {
                    $subQuery->where('is_fulfilled', false);
                })->where('is_printed', true);
            } elseif ($this->status === 'notYetPulled') {
                $query->whereHas('salesOrderItems', function ($subQuery) {
                    $subQuery->where('is_fulfilled', false);
                });
            }
        }

        // Apply sales type filter
        if ($this->salesType) {
            $query->where('sales_type_id', $this->salesType);
        }

        $this->orders = $query->where(function ($q) {
            $q->where('sales_order_number', 'like', '%'.$this->search.'%')
                ->orWhere('phone_number', 'like', '%'.$this->search)     //search last digit phone number
                ->orWhereHas('event', function ($subQuery) {
                    $subQuery->where('name', 'like', '%'.$this->search.'%');
                })->orWhereHas('customer', function ($subQuery) {
                    $subQuery->where('name', 'like', '%'.$this->search.'%');
                });
        })->orderBy($this->sortBy, $this->sortDirection)->paginate(config('settings.pagination'));

        foreach ($this->orders as $order) {
            $preference = $this->sortingPreferences[$order->id] ?? ['criteria' => 'event_name', 'direction' => 'asc'];
            $criteria = $preference['criteria'];
            $direction = $preference['direction'];

            $order->salesOrderItems = $order->salesOrderItems->sortBy(function ($item) use ($criteria) {
                if ($criteria === 'category') {
                    return optional(optional($item->product)->category)->name ?? 'zzz';
                } elseif ($criteria === 'brand') {
                    return optional(optional($item->product)->brand)->name ?? 'zzz';
                } elseif ($criteria === 'name') {
                    return optional($item->product)->name ?? 'zzz';
                } elseif ($criteria === 'color') {
                    return optional($item->product)->color ?? 'zzz';
                } elseif ($criteria === 'size') {
                    return optional($item->product)->size ?? 'zzz';
                } else {
                    return $item->{$criteria} ?? '';
                }
            }, SORT_REGULAR, $direction !== 'asc');
            // Add more criteria as needed
        }
    }

    public function updated($propertyName)
    {
        $resettableProperties = [
            'startDate',
            'endDate',
            'event_id',
            'status',
            'search',
            'userId',
            'salesType',
        ];

        if (in_array($propertyName, $resettableProperties)) {
            $this->resetPage();
        }
    }

    public function printLabel($salesOrderId)
    {
        // Get the sales order by its ID
        $salesOrder = SalesOrder::find($salesOrderId);

        // Prepare the data for the label
        $admin = $salesOrder->event->createdByUser;
        $salesOrderNumber = $salesOrder->sales_order_number;
        $customerName = $salesOrder->customer->name;
        $customerPhoneNumber = $salesOrder->phone_number;
        $customerAddress = $salesOrder->address;
        $itemsOrdered = [];
        $categories = collect();

        foreach ($salesOrder->salesOrderItems as $item) {
            $product = $item->product; // Assuming you have a product relationship on the SalesOrderItem model
            $categories->push($product->category->name);

            // $itemName = $product->name;
            // $itemColor = $product->color;
            // $itemSize = $product->size;
            // $quantity = $item->quantity;

            // $itemsOrdered[] = [
            //     'name' => $itemName,
            //     'category' => $product->category->name,
            //     'color' => $itemColor,
            //     'size' => $itemSize,
            //     'quantity' => $quantity,
            // ];
        }

        $uniqueCategories = $categories->unique();
        $categoriesString = $uniqueCategories->implode(', ');
        $salesOrder->update(['is_printed' => true]);

        // You can create a view for the label or format the data as needed
        $labelView = view('sales-order.label', compact('admin', 'salesOrderNumber', 'customerName', 'customerPhoneNumber', 'customerAddress', 'categoriesString'));

        // Print or display the label (you can define how to handle this)
        // For example, you can return the label view as a response
        return $labelView;
    }

    public function toggleAccordion($orderId)
    {
        if (isset($this->accordionOpen[$orderId])) {
            unset($this->accordionOpen[$orderId]);
        } else {
            $this->accordionOpen[$orderId] = true;
        }
    }

    public function changeSorting($orderId, $criteria)
    {
        // Check if the criteria is already set and toggle the direction
        if (isset($this->sortingPreferences[$orderId]) && $this->sortingPreferences[$orderId]['criteria'] === $criteria) {
            $this->sortingPreferences[$orderId]['direction'] = $this->sortingPreferences[$orderId]['direction'] === 'asc' ? 'desc' : 'asc';
        } else {
            // Set the new criteria and default to ascending direction
            $this->sortingPreferences[$orderId] = [
                'criteria' => $criteria,
                'direction' => 'asc',
            ];
        }
    }
}
