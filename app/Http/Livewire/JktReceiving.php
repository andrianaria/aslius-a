<?php

namespace App\Http\Livewire;

// app/Http/Livewire/JktReceiving.php

use App\Models\JktReceiving as JktReceivingRecord;
use App\Models\PackingLabel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class JktReceiving extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $search = '';

    public $sortBy = 'id';

    public $sortDirection = 'desc';

    protected $packingLabels;

    public $startDate;

    public $endDate;

    public function mount()
    {
        // Set default date
        $this->startDate ??= now()->firstOfMonth()->subMonths(3)->format('Y-m-d');
        $this->endDate ??= now()->endOfMonth()->format('Y-m-d');
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStartDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->resetPage();
    }

    public function deleteZeroQuantityReceiving($packingLabelId)
    {
        try {
            DB::transaction(function () use ($packingLabelId) {
                $packingLabel = PackingLabel::lockForUpdate()->findOrFail($packingLabelId);
                $totalQuantity = (float) $packingLabel->packingLabelItems()->sum('quantity');
                $receivedCount = JktReceivingRecord::where('packing_label_id', $packingLabel->id)
                    ->lockForUpdate()
                    ->get(['id'])
                    ->count();

                if ($totalQuantity != 0) {
                    throw new \RuntimeException('Only JKT receiving with zero quantity can be deleted.');
                }

                if ($receivedCount > 0) {
                    throw new \RuntimeException('This receiving already has received stock. Reduce the received quantity to zero before deleting it.');
                }

                $packingLabel->delete();
            });

            session()->flash('success', 'Empty JKT receiving deleted successfully.');
            $this->resetPage();
        } catch (\RuntimeException $exception) {
            session()->flash('error', $exception->getMessage());
        }
    }

    public function render()
    {
        $this->getData();

        return view('livewire.jkt-receiving', [
            'packingLabels' => $this->packingLabels,
        ]);
    }

    public function getData()
    {
        $query = PackingLabel::query()
            ->select('packing_labels.*')
            ->where(function ($query) {
                $query->whereHas('packingLabelItems')
                    ->orWhere('packing_labels.jkt_stock', true);
            });

        $sortMap = [
            'id' => 'packing_labels.id',
            'created_at' => 'packing_labels.created_at',
        ];

        $sortColumn = $sortMap[$this->sortBy] ?? 'packing_labels.id';

        $query->withSum('packingLabelItems', 'quantity');

        $query->withSum('packingLabelItems', 'stock_received');

        // if ($this->startDate) {
        $query->whereDate('packing_labels.created_at', '>=', $this->startDate);
        // }
        // if ($this->endDate) {
        $query->whereDate('packing_labels.created_at', '<=', $this->endDate);
        // }
        // Add your filters and search logic similar to SalesOrderList.php

        $this->packingLabels = $query
            // ->where('status', '=', 'shipped')            //packing label doesn't need status shipped to be shown
            ->where(function ($query) {
                $query->where('packing_labels.packing_label_number', 'like', '%'.$this->search.'%')
                    ->orWhere('packing_labels.remarks', 'like', '%'.$this->search.'%');
            })
            ->orderBy($sortColumn, $this->sortDirection)
            ->paginate(config('settings.pagination'));

    }
}
