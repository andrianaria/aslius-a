<?php

namespace App\Http\Livewire;

use App\Models\Event;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ConfirmDownPayment extends Component
{
    use WithPagination;
    public $search = '';
    protected $unconfirmedPayments;
    public $status = '';
    public $sortBy = 'created_at'; // Default sorting column
    public $sortDirection = 'desc'; // Default sorting direction
    public $userId;
    public $eventId;
    public $events;
    public $users;
    public $startDate;
    public $endDate;

    protected $listeners = ['refreshData' => 'refreshData'];

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updated($propertyName)
    {
        $resettableProperties = [
            'startDate',
            'endDate',
            'eventId',
            'status',
            'search',
            'userId'
        ];

        if (in_array($propertyName, $resettableProperties)) {
            $this->resetPage();
        }
    }

    public function refreshData()
    {
        $this->getData();
    }

    public function getData()
    {
        $query = Payment::where('is_dp', true)
            ->where(function ($query) {
                $searchTerm = strtolower($this->search);
                $query->whereRaw('LOWER(account_name) like ?', ['%' . $searchTerm . '%'])
                    // ->orWhereRaw('LOWER(account_number) like ?', ['%' . $searchTerm . '%'])
                    ->orWhereHas('salesOrder', function ($query) use ($searchTerm) {
                        $query->whereRaw('LOWER(sales_order_number) like ?', ['%' . $searchTerm . '%'])
                            ->orWhereHas('customer', function ($query) use ($searchTerm) {
                                $query->whereRaw('LOWER(name) like ?', ['%' . $searchTerm . '%'])
                                    ->orWhereRaw('RIGHT(LOWER(phone), 4) like ?', [substr($searchTerm, -4)]);
                            });
                    });
            });
        $query->whereHas('salesOrder', function ($query) {
            $query->where('is_canceled', false);
        });
        if ($this->status) {
            if ($this->status === 'confirmed') {
                $query->where('is_confirmed', true)
                    ->whereHas('salesOrder', function ($query) {
                        $query->where('is_paid', false);
                    });
            } else if ($this->status === 'unconfirmed') {
                $query->where('is_confirmed', false)
                    ->whereHas('salesOrder', function ($query) {
                        $query->where('is_confirmed_paid', false);
                    });
            } else if ($this->status === 'final') {
                $query->whereHas('salesOrder', function ($query) {
                    $query->where('is_paid', true)
                        ->where('is_confirmed_paid', 'false');
                });
            }
        }
        if ($this->userId) {
            $query->where('created_by', $this->userId);
        }
        if ($this->startDate) {
            $query->where('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('created_at', '<=', $this->endDate);
        }
        // Add the condition for event_id if it exists
        if ($this->eventId) {
            $query->whereHas('salesOrder', function ($query) {
                $query->where('event_id', $this->eventId);
            });
        }
        $this->unconfirmedPayments = $query
            ->with('salesOrder') // Ensure you have a `salesOrder` relationship defined in your Payment model
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));
    }

    public function mount()
    {
        // Set default start date to the first day of the current month
        // $this->startDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();

        // Set default end date to today's date
        // $this->endDate = Carbon::today()->toDateString();
        $this->events = Event::where('is_active', true)->orderBy('date', 'desc')->get();
        $this->users = User::all();
    }

    public function render()
    {
        $this->getData();
        return view('livewire.confirm-down-payment', [
            'unconfirmedPayments' => $this->unconfirmedPayments,
            'users' => $this->users,
            'events' => $this->events
        ]);
    }
}
