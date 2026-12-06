<?php

namespace App\Http\Livewire;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use LivewireUI\Modal\ModalComponent;

class ProductCreateModal extends ModalComponent
{
    use WithFileUploads;

    public $products;
    public $categories;
    public $brands;
    public $selectedCategory;
    public $selectedBrand;
    public $isEditing = false;
    public $productPicture;
    public $barcodePicture;
    public $name;

    protected function rules()
    {
        return [
            'products.name' => 'required|string',
            'products.barcode' => 'nullable|string',
            'products.category_id' => 'required|exists:categories,id',
            'products.brand_id' => 'required|exists:brands,id',
            'products.color' => 'nullable|string',
            'products.size' => 'nullable|string',
            'products.description' => 'nullable|string',
            'products.dimension' => 'nullable|string',
            'products.currency' => 'nullable|string',
            'products.price_po' => 'nullable|numeric',
            'products.price_live' => 'nullable|numeric',
            'products.price_ig' => 'nullable|numeric',
            'products.internal_barcode' => 'required|string',
            'products.purchase_price' => 'nullable|numeric',
            'products.is_active' => 'required|boolean',
            'products.merchant_id' => 'required|numeric',
            'products.picture_url' => 'nullable|string|max:2048',
            'products.barcode_url' => 'nullable|string|max:2048',
            'products.upc' => 'nullable|string|max:2048',
            'products.remarks' => 'nullable|string'
        ];
    }

    public function mount($productId = null)
    {
        $this->categories = Category::all();
        $this->brands = Brand::all();

        if ($productId) {
            $this->products = Product::find($productId);
            $this->name = $this->products->name;
            $this->selectedCategory = $this->products->category_id;
            $this->selectedBrand = $this->products->brand_id;
            $this->isEditing = true;
        } else {
            $this->products = new Product();
            $this->products->currency = 'IDR';
            $this->products->is_active = true;
            $this->products->purchase_price = 0;
            $this->products->price_ig = 0;
        }
    }

    public function render()
    {
        return view('livewire.product-create-modal');
    }

    public function store()
    {
        $this->products->category_id = $this->selectedCategory;
        $this->products->brand_id = $this->selectedBrand;
        $this->products->price_live = $this->products->price_ig;
        $this->products->price_po = $this->products->price_ig;

        if ($this->productPicture) {
            $productPicturePath = $this->productPicture->store('product_pictures', 'public');
            $this->products->picture_url = Storage::url($productPicturePath);
        }

        if ($this->barcodePicture) {
            $barcodePicturePath = $this->barcodePicture->store('barcode_pictures', 'public');
            $this->products->barcode_url = Storage::url($barcodePicturePath);
        }

        if ($this->products->id) {
            $data = $this->validate();

            $data['updated_by'] = Auth::user()->id;
            $this->products->update($data['products']);
        } else {
            $this->products->merchant_id = Auth::user()->merchant_id;
            $timestamp = now()->format('YmdHis');
            $internalBarcode = 'RRK' . $this->products->id . $timestamp;

            $this->products->internal_barcode = $internalBarcode;
            $data = $this->validate();
            $data['created_by'] = Auth::user()->id;
            $data['updated_by'] = Auth::user()->id;

            $this->products->create($data['products']);
        }

        $this->emit('productCreated');
        $this->closeModal();
    }
}
