<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $isEditing ? 'Edit Product' : 'Add Product' }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="store" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="product_picture" class="block text-sm font-medium text-gray-700 mb-2">
                                    Product Image
                                </label>
                                <div>
                                    @if ($products->picture_url)
                                        <img src="{{ $products->picture_url }}" alt="Product Picture" width="200px"
                                            height="auto">
                                    @endif
                                </div>
                                Upload (Max 2MB)
                                <input wire:model="productPicture" type="file" id="product_picture"
                                    name="product_picture"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('products.picture_url')
                                    <span class="text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- <div>
                                <label for="barcode_picture" class="block text-sm font-medium text-gray-700 mb-2">
                                    Barcode Image
                                </label>
                                <div>
                                    @if ($products->barcode_url)
                                        <img src="{{ $products->barcode_url }}" alt="Barcode Picture" width="200px"
                                            height="auto">
                                    @endif
                                </div>
                                Upload (Max 2MB)
                                <input wire:model="barcodePicture" type="file" id="barcode_picture"
                                    name="barcode_picture"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('products.barcode_url')
                                    <span class="text-red-600">{{ $message }}</span>
                                @enderror
                            </div> --}}
                        </div>

                        <div class="grid">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Product Name
                                </label>
                                <input wire:model="products.name" type="text" id="name" name="name"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('products.name')
                                    <span class="text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <!-- Barcode field here if needed -->
                            </div>
                        </div>

                        <div class="grid">
                            <div>
                                <label for="upc" class="block text-sm font-medium text-gray-700 mb-2">
                                    Universal Product Code (Optional)
                                </label>
                                <input wire:model="products.upc" type="text" id="upc" name="upc"
                                    class="uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('products.upc')
                                    <span class="text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                            {{-- <div>
                                <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">
                                    Barcode
                                </label>
                                <input wire:model="products.barcode" type="text" id="barcode" name="barcode"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('products.barcode')
                                    <span class="text-red-600">{{ $message }}</span>
                                @enderror
                            </div> --}}
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div wire:ignore>
                                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                                    Category
                                </label>
                                <select wire:model="selectedCategory" id="category" name="category"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ strtoupper($category->name) }}</option>
                                    @endforeach
                                </select>
                                @error('products.category_id')
                                    <span class="text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div wire:ignore>
                                <label for="brand" class="block text-sm font-medium text-gray-700 mb-2">
                                    Brand
                                </label>
                                <select wire:model="selectedBrand" id="brand" name="brand"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    <option value="">Select Brand</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}">{{ strtoupper($brand->name) }}</option>
                                    @endforeach
                                </select>
                                @error('products.brand_id')
                                    <span class="text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                                Color
                            </label>
                            <input wire:model="products.color" type="text" id="color" name="color"
                                class="uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            @error('products.color')
                                <span class="text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="size" class="block text-sm font-medium text-gray-700 mb-2">
                                Size
                            </label>
                            <input wire:model="products.size" type="text" id="size" name="size"
                                class="uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            @error('products.size')
                                <span class="text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Description (Optional)
                            </label>
                            <textarea wire:model="products.description" id="description" name="description" rows="3"
                                class="uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                            @error('products.description')
                                <span class="text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="purchase-price" class="block text-sm font-medium text-gray-700 mb-2">
                                US Purchase Price ($) (Optional)
                            </label>
                            <input wire:model="products.purchase_price" type="text" id="purchase-price"
                                name="purchase-price"
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            @error('products.purchase_price')
                                <span class="text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                Selling Price (IDR) (Optional)
                            </label>
                            <input wire:model="products.price_ig" type="text" id="price" name="price"
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                Notes (Optional)
                            </label>
                            <textarea wire:model="products.remarks" type="remarks" id="price" name="price"
                                class="uppercase mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"> </textarea>
                            @error('products.remarks')
                                <span class="text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Additional fields can be added here -->

                        <div class="mt-4 text-right">
                            <button wire:click="closeModal" class="btn btn-secondary">Close</button>
                            <button type="submit" class="btn btn-primary">
                                {{ $isEditing ? 'Update' : 'Create' }} Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('rollrock:ready', function() {
        $('#category').select2().on('change', function() {
            @this.set('selectedCategory', $(this).val());
        });
        $('#brand').select2().on('change', function() {
            @this.set('selectedBrand', $(this).val());
        });
        $('#category').select2({
            width: '100%' // Or other desired width
        });
        $('#brand').select2({
            width: '100%' // Or other desired width
        });
    });
</script>
