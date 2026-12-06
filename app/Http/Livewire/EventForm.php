<?php

namespace App\Http\Livewire;

use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class EventForm extends Component
{
    use WithPagination;
    public $name;
    public $date;
    public $merchant_id;
    public $isEditing = false;
    public $showInactive = false;
    public $currentPage = 1;

    public $search = '';
    public $sortBy = 'name'; // Default sorting column
    public $sortDirection = 'asc'; // Default sorting direction
    public $startDate;
    public $endDate;

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        // Default to the current month
        $this->startDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
        $this->endDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
    }

    public function render()
    {
        $events = Event::query()
            ->select(['events.*']) // Select all columns from events
            ->withCount([
                'orders as shipped_orders_count' => function ($query) {
                    $query->where('is_shipped', true);
                },
                'orders as paid_not_shipped_orders_count' => function ($query) {
                    $query->where('is_paid', true)->where('is_shipped', false);
                },
                'orders as canceled_orders_count' => function ($query) {
                    $query->where('is_canceled', true);
                },
            ])
            ->where('name', 'like', '%' . $this->search . '%')
            ->whereBetween('date', [$this->startDate, $this->endDate]) // Filter by date range
            ->when($this->showInactive, function ($query) {
                return $query->where('is_active', false);
            })
            ->when(!$this->showInactive, function ($query) {
                return $query->where('is_active', true);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));

        return view('livewire.event-form', ['events' => $events]);
    }

    public function createEvent()
    {
        Event::create([
            'name' => $this->name,
            'date' => $this->date,
            'merchant_id' => 1,
            'created_by' => Auth::user()->merchant_id,
            'updated_by' => Auth::user()->merchant_id,
        ]);

        // Reset fields after creation
        $this->resetFields();

        session()->flash('success', 'Event is saved.');
    }

    public function toggleActive($eventId)
    {
        $event = Event::find($eventId);
        if ($event) {
            $isActive = !$event->is_active;
            $event->update(['is_active' => $isActive]);
            $this->search = ''; // Reset search to refresh the product list
            if ($isActive) {
                $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Event is active.']);
            } else {
                $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Event is inactive.']);
            }
            $this->emit('refreshComponent');
        }
    }

    public function resetFields()
    {
        $this->name = '';
        $this->date = '';
        $this->merchant_id = '';
    }
}
