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

                <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Category Name</label>
                            <input type="text" name="category_name" class="form-control" placeholder="Enter category name" value="{{ old('category_name') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Parent Category</label>
                            <select name="parent_category_id" class="form-control">
                                <option value="">-- None (Top Level) --</option>
                                @foreach($categories as $parent)
                                <option value="{{ $parent->category_id }}" {{ old('parent_category_id') == $parent->category_id ? 'selected' : '' }}>
                                    {{ $parent->category_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Description</label>
                            <textarea name="category_description" class="form-control">{{ old('category_description') }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Category Image</label>
                            <input type="file" name="category_image" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="{{ old('display_order', 0) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>

            <x-app.footer />
        </div>
    </main>
</x-app-layout>