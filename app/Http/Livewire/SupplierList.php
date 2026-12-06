<?php

namespace App\Http\Livewire;

use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

class SupplierList extends Component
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

    public function render()
    {
        $suppliers = Supplier::query()
            ->where('name', 'like', '%'.$this->search.'%')
            ->orWhere('email', 'like', '%'.$this->search.'%')
            ->orWhere('phone', 'like', '%'.$this->search.'%')
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));

        return view('livewire.supplier-list', ['suppliers' => $suppliers]);
    }

    // Other methods, e.g., deleteSupplier, editSupplier, etc.
    public function deleteSupplier($supplierId)
    {
        $supplier = Supplier::find($supplierId);

        if ($supplier) {
            $supplier->delete();
            $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Supplier has been deleted successfully.']);
        }
    }
}
