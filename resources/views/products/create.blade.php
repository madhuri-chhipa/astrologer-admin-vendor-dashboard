<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Add New Category</h4>

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter product name" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>SKU</label>
                            <input type="text" name="sku" class="form-control" placeholder="Enter product SKU" value="{{ old('sku') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Original Price</label>
                            <input type="number" step="0.01" name="original_price" placeholder="Enter product original price" class="form-control" value="{{ old('original_price') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Sale Price</label>
                            <input type="number" step="0.01" name="sale_price" class="form-control" placeholder="Enter product sale price" value="{{ old('sale_price') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Quantity</label>
                            <input type="number" name="quantity" class="form-control" placeholder="Enter product quantity" value="{{ old('quantity', 0) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-control" id="category_select">
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Subcategory</label>
                            <select name="subcategory_id" class="form-control" id="subcategory_select">
                                <option value="">-- Select Subcategory --</option>
                                @foreach($subcategories as $subcat)
                                <option value="{{ $subcat->id }}">{{ $subcat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Short Description</label>
                            <textarea name="short_description" class="form-control" placeholder="Enter product short description">{{ old('short_description') }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" placeholder="Enter product description">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Images (Multiple allowed)</label>
                            <input type="file" name="images[]" multiple class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Attributes (JSON)</label>
                            <textarea name="attributes" class="form-control" placeholder="Enter product attributes">{{ old('attributes') }}</textarea>
                            <small class="text-muted">Example: {"color":"red","size":"L"}</small>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </form>
            </div>

            <x-app.footer />
        </div>
    </main>
    <script>
        const categories = @json($categories);
        const categorySelect = document.getElementById('category_select');
        const subcategorySelect = document.getElementById('subcategory_select');

        categorySelect.addEventListener('change', function() {
            subcategorySelect.innerHTML = '<option value="">-- Select Subcategory --</option>';
            const selected = categories.find(c => c.id == this.value);
            if (selected && selected.subcategories) {
                JSON.parse(selected.subcategories).forEach(sub => {
                    const opt = document.createElement('option');
                    opt.value = sub.id ?? sub;
                    opt.text = sub.name ?? sub;
                    subcategorySelect.appendChild(opt);
                });
            }
        });
    </script>

</x-app-layout>