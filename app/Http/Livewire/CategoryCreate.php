<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoryCreate extends Component
{
    public $name;
    public $slug;
    public $remarks;
    public $category;
    public $isEditing = false;

    public function mount($categoryId = null)
    {
        if ($categoryId) {
            $this->category = Category::find($categoryId);
            $this->name = $this->category->name;
            $this->slug = $this->category->slug;
            $this->remarks = $this->category->remarks;
            $this->isEditing = true;
        } else {
            $this->category = new Category();
        }
    }

    public function generateSlug()
    {
        $this->slug = strtolower(str_replace(' ', '-', $this->name));
    }

    public function updatedName()
    {
        $this->generateSlug(); // Update slug when name changes
    }

    public function render()
    {
        return view('livewire.category-create');
    }

    public function store()
    {
        $data = $this->validate([
            'name' => ['required', 'string', Rule::unique('categories')->ignore($this->category->id ?? null),],
            'slug' => [
                'required',
                'string',
                Rule::unique('categories')->ignore($this->category->id ?? null, 'id'),
            ],
            'remarks' => 'nullable|string',
        ]);

        // Perform the necessary actions to save the category
        if ($this->isEditing) {
            $data['updated_by'] = Auth::user()->id;
            $this->category->update($data);
        } else {
            $data['merchant_id'] = Auth::user()->merchant_id;
            $data['created_by'] = Auth::user()->id;
            $data['updated_by'] = Auth::user()->id;
            $this->category->create($data);
            $this->reset(['category']);
        }

        session()->flash('success_message',  'Category "' . $data['name'] . '" has been successfully saved.');

        return redirect('/categories');
    }
}
