<?php

namespace App\Http\Livewire;

use App\Models\Brand;
use Livewire\Component;
use Livewire\WithPagination;

class BrandList extends Component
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
        $brands = Brand::query()
            ->where('name', 'like', '%'.$this->search.'%')
            ->orWhere('remarks', 'like', '%'.$this->search.'%')
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));

        return view('livewire.brand-list', ['brands' => $brands]);
    }

    public function deleteBrand($brandId)
    {
        $brand = Brand::find($brandId);

        if ($brand) {
            if ($brand->products->count() > 0) {
                $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => "Brand can not be deleted because it's still have products"]);
            } else {
                $brand->delete();
                $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Brand is deleted.']);
            }
        }
    }
}
