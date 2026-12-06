<?php

namespace App\Http\Livewire;

use App\Models\PackingLabel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class PackingListCogsReport extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $search = '';

    public $sortBy = 'id';

    public $sortDirection = 'desc';

    protected $packingLabels;

    public $startDate;

    public $endDate;

    public $totals;

    public $status;

    public $incompleteCogs = [];

    public function mount()
    {
        // Set default date
        $this->startDate ??= now()->firstOfMonth()->format('Y-m-d');
        $this->endDate ??= now()->endOfMonth()->format('Y-m-d');

        $this->getData();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->getData();
    }

    public function render()
    {
        $this->getData();

        return view('livewire.packing-list-cogs-report', [
            'packingLabels' => $this->packingLabels,
            'totals' => $this->totals,
        ]);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['startDate', 'endDate', 'status', 'search'])) {
            $this->resetPage();
        }
    }

    public function getData()
    {
        $query = PackingLabel::query();

        // Only include packingLabels with status 'shipped'
        $query->where('status', 'shipped');

        if (! $this->startDate) {
            $this->startDate = now()->firstOfMonth()->format('Y-m-d');
            $this->endDate = now()->endOfMonth()->format('Y-m-d');
        }
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }
        if ($this->status) {
            if ($this->status === 'paid') {
                $query->where('is_paid', true);
            } elseif ($this->status === 'unpaid') {
                $query->where('is_paid', false);
            }
        }

        // Add your filters and search logic similar to SalesOrderList.php
        if ($this->search) {
            $query->where(function ($query) {
                $query->where('packing_label_number', 'like', '%'.$this->search.'%')
                    ->orWhere('shipping_tracking_number', 'like', '%'.$this->search.'%')
                    ->orWhere('logistics_name', 'like', '%'.$this->search.'%');
            });
        }

        // Include the total_cogs for each packingLabel
        $query->withCount(['packingLabelItems as box_count' => function ($query) {
            $query->select(DB::raw('COUNT(DISTINCT box)'));
        }])
            ->withSum('packingLabelItems', 'quantity');

        // Check for incomplete COGS data
        $this->incompleteCogs = $query->with(['packingLabelItems' => function ($query) {
            $query->whereNull('total_cogs');
        }])->get()->mapWithKeys(function ($item) {
            return [$item->id => $item->packingLabelItems->isNotEmpty()];
        });

        // Ordering and pagination
        $this->packingLabels = $query->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));

        // Calculate totals
        $this->totals = $query->get()->reduce(function ($carry, $item) {
            $carry['subtotal_cogs'] += $item->packingLabelItems->sum('subtotal_cogs');
            $carry['total_tax'] += $item->packingLabelItems->sum('total_tax');
            $carry['total_cogs'] += $item->packingLabelItems->sum('total_cogs');

            return $carry;
        }, ['subtotal_cogs' => 0, 'total_tax' => 0, 'total_cogs' => 0]);
    }

    // Add updated hooks for search, startDate, and endDate
    public function updatedSearch()
    {
        $this->getData();
    }

    public function updatedStartDate()
    {
        $this->getData();
    }

    public function updatedEndDate()
    {
        $this->getData();
    }
}
