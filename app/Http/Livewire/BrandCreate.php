<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;

class BrandCreate extends Component
{
    public $name;
    public $slug;
    public $description;
    public $isEditing = false;
    public $brand;

    public function mount($brandId = null)
    {
        if ($brandId) {
            $this->brand = Brand::find($brandId);
            $this->name = $this->brand->name;
            $this->slug = $this->brand->slug;
            $this->description = $this->brand->description;
            $this->isEditing = true;
        } else {
            $this->brand = new Brand();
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

    public function store()
    {
        $data = $this->validate([
            'name' => 'required|string',
            'slug' => 'required|string',
            'description' => 'nullable|string',
        ]);

        if ($this->isEditing) {
            $data['updated_by'] = Auth::user()->id;
            $this->brand->update($data);
        } else {
            $data['merchant_id'] = Auth::user()->merchant_id;
            $data['created_by'] = Auth::user()->id;
            $data['updated_by'] = Auth::user()->id;
            $this->brand->create($data);
            $this->reset(['brand']);
        }

        session()->flash('success_message',  'Brand "' . $data['name'] . '" has been successfully saved.');

        return redirect('/brands');
    }

    public function render()
    {
        return view('livewire.brand-create');
    }
}
