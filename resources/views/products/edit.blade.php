<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Edit Category</h4>
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter product name" value="{{ old('name', $product->name) }}">
                            @error('name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- SKU -->
                        <div class="col-md-6 mb-3">
                            <label>SKU</label>
                            <input type="text" name="sku" class="form-control" placeholder="Enter product SKU" value="{{ old('sku', $product->sku) }}">
                            @error('sku')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Original Price -->
                        <div class="col-md-6 mb-3">
                            <label>Original Price</label>
                            <input type="number" step="0.01" name="original_price" class="form-control" placeholder="Enter product original price" value="{{ old('original_price', $product->original_price) }}">
                            @error('original_price')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Sale Price -->
                        <div class="col-md-6 mb-3">
                            <label>Sale Price</label>
                            <input type="number" step="0.01" name="sale_price" class="form-control" placeholder="Enter product sale price" value="{{ old('sale_price', $product->sale_price) }}">
                            @error('sale_price')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Quantity -->
                        <div class="col-md-6 mb-3">
                            <label>Quantity</label>
                            <input type="number" name="quantity" class="form-control" placeholder="Enter product quantity" value="{{ old('quantity', $product->quantity) }}">
                            @error('quantity')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-control" id="category_select">
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->category_name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Subcategory -->
                        <div class="col-md-6 mb-3">
                            <label>Subcategory</label>
                            <select name="subcategory_id" class="form-control" id="subcategory_select">
                                <option value="">-- Select Subcategory --</option>
                                @if(old('category_id'))
                                @foreach($subcategories[old('category_id')] ?? [] as $subcat)
                                <option value="{{ $subcat->id }}" {{ old('subcategory_id') == $subcat->id ? 'selected' : '' }}>
                                    {{ $subcat->category_name }}
                                </option>
                                @endforeach
                                @endif
                            </select>
                            @error('subcategory_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Short Description -->
                        <div class="col-md-6 mb-3">
                            <label>Short Description</label>
                            <textarea name="short_description" class="form-control" placeholder="Enter product short description">{{ old('short_description', $product->short_description) }}</textarea>
                            @error('short_description')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="col-md-6 mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" placeholder="Enter product description">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Images -->
                        <div class="col-md-6 mb-3">
                            <label>Images (Multiple allowed)</label>
                            <input type="file" name="images[]" multiple class="form-control">
                            @error('images')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Attributes -->
                        <!-- <div class="col-md-6 mb-3">
                            <label>Attributes (JSON)</label>
                            <textarea name="attributes" class="form-control" placeholder="Enter product attributes">{{-- old('attributes', $product->attributes) --}}</textarea>
                            <small class="text-muted">Example: {"color":"red","size":"L"}</small>
                            @error('attributes')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div> -->
                    </div>

                    <button type="submit" class="btn btn-primary">Update Product</button>
                </form>
            </div>

            <x-app.footer />
        </div>
    </main>
    <script>
        const allSubcategories = @json($subcategories); // grouped by parent_category_id
        const categorySelect = document.getElementById('category_select');
        const subcategorySelect = document.getElementById('subcategory_select');

        categorySelect.addEventListener('change', function() {
            const selectedId = this.value;
            subcategorySelect.innerHTML = '<option value="">-- Select Subcategory --</option>';

            if (selectedId && allSubcategories[selectedId]) {
                allSubcategories[selectedId].forEach(sub => {
                    const opt = document.createElement('option');
                    opt.value = sub.id;
                    opt.text = sub.category_name;
                    subcategorySelect.appendChild(opt);
                });
            }
        });
    </script>
</x-app-layout>