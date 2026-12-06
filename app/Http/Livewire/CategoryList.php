<?php

namespace App\Http\Livewire;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryList extends Component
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
        $categories = Category::query()
            ->where('name', 'like', '%'.$this->search.'%')
            ->orWhere('remarks', 'like', '%'.$this->search.'%')
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));

        return view('livewire.category-list', ['categories' => $categories]);
    }

    public function deleteCategory($categoryId)
    {
        $category = Category::find($categoryId);

        if ($category) {
            if ($category->products->count() > 0) {
                $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => 'This category can not be deleted because it still have products.']);
            } else {
                $category->delete();
                $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Category is deleted.']);
            }
        }
    }
}
