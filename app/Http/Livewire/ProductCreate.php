<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

class ProductCreate extends Component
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
    public $sizes = []; // New array for sizes
    public $previewUrl;

    protected function rules()
    {
        return [
            'products.name' => 'required|string',
            'products.barcode' => 'nullable|string',
            'products.category_id' => 'required|exists:categories,id',
            'products.brand_id' => 'required|exists:brands,id',
            'products.color' => 'nullable|string',
            // 'products.size' => 'nullable|string',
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
            $this->sizes = [$this->products->size];
            $this->isEditing = true;
        } else {
            $this->products = new Product();
            $this->products->currency = 'IDR';
            $this->products->is_active = true;
            $this->products->purchase_price = 0;
            $this->products->price_ig = 0;
            $this->sizes = [''];
        }
    }

    public function render()
    {
        return view('livewire.product-create');
    }

    public function addSize()
    {
        $this->sizes[] = '';
    }

    public function removeSize($index)
    {
        unset($this->sizes[$index]);
        $this->sizes = array_values($this->sizes);
    }

    public function updatedProductPicture()
    {
        $this->validate([
            'productPicture' => 'image|max:2048', // Ensure it's an image and max 2MB
        ]);

        if ($this->productPicture) {
            $path = $this->productPicture->store('public/temp'); // Store in public/temp/
            $this->previewUrl = Storage::url($path); // Generate public URL
        }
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

        $sizes = array_filter($this->sizes); // Filter out empty size fields

        $isFirstProduct = true;
        $isSizesEmpty = empty($sizes); // Check if sizes array is empty

        // If sizes array is empty, add an empty size to process
        if ($isSizesEmpty) {
            $sizes[] = '';
        }
        foreach ($sizes as $size) {
            // if (empty($size)) {
            //     continue; // Skip empty size fields
            // }

            if ($this->products->id) {
                // If editing, update the existing product
                $this->products->size = $size;
                $this->products->save();
                break; // Exit loop since we only update one product in edit mode
            }
            $product = $this->products->replicate();
            $product->size = $size;
            $product->merchant_id = Auth::user()->merchant_id;
            $timestamp = now()->format('YmdHis');
            $internalBarcode = 'RRK' . $product->id . $timestamp;

            $product->internal_barcode = $internalBarcode;

            if ($isFirstProduct) {
                // Keep the UPC for the first product
                $isFirstProduct = false;
            } else {
                // Clear the UPC for subsequent products
                $product->upc = null;
            }

            if (!$this->isEditing) {
                $product->created_by = Auth::user()->id;
            }
            $product->updated_by = Auth::user()->id;
            $product->save();
        }

        session()->flash('success_message',  'Product "' . $this->products->name . '" is saved.');

        return redirect('/products');
    }
}
