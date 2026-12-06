<?php

namespace App\Http\Livewire;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerList extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $search = '';

    public $sortBy = 'name'; // Default sorting column

    public $sortDirection = 'asc'; // Default sorting direction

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

    public function render()
    {
        $customers = Customer::query()
            ->where('name', 'like', '%'.$this->search.'%')
            ->orWhere('email', 'like', '%'.$this->search.'%')
            ->orWhere('phone', 'like', '%'.$this->search.'%')
            ->orWhere('city', 'like', '%'.$this->search.'%')
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));

        return view('livewire.customer-list', ['customers' => $customers]);
    }

    // Other methods, e.g., deleteCustomer, editCustomer, etc.
    public function deleteCustomer($customerId)
    {
        $customer = Customer::find($customerId);

        if ($customer) {
            if ($customer->salesOrders()->exists()) {
                $this->dispatchBrowserEvent('showToast', [
                    'type' => 'warning',
                    'message' => 'Cannot delete: this customer has Sales Orders.',
                ]);

                return;
            }
            $customer->delete();
            $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Customer is deleted.']);
        }
    }
}
