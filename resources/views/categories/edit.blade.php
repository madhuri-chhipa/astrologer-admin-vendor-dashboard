<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Categories" subtitle="Edit Category" titleUrl="{{ route('categories.list') }}"/>

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Edit Category</h4>
                <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <!-- Category Name -->
                        <div class="col-md-6 mb-3">
                            <label>Category Name</label>
                            <input type="text" name="category_name" class="form-control" placeholder="Enter category name" value="{{ old('category_name', $category->category_name) }}">
                            @error('category_name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Parent Category -->
                        <div class="col-md-6 mb-3">
                            <label>Parent Category</label>
                            <select name="parent_category_id" class="form-control">
                                <option value="">-- Select Parent Category --</option>
                                @foreach($categories as $parent)
                                <option value="{{ $parent->id }}" {{ old('parent_category_id', $category->parent_category_id) == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->category_name }}
                                </option>
                                @endforeach
                            </select>
                            @error('parent_category_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                         <!-- meta -->
                        <div class="col-md-6 mb-3">
                            <label>Meta Tag</label>
                            <input type="text" name="meta_tag" class="form-control" placeholder="Enter meta tag" value="{{ old('meta_tag', $category->meta_tag) }}">
                            @error('meta_tag')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Meta Keyword</label>
                            <input type="text" name="meta_keyword" class="form-control" placeholder="Enter meta keyword" value="{{ old('meta_keyword', $category->meta_keyword) }}">
                            @error('meta_keyword')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                         <div class="col-md-6 mb-3">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control" placeholder="Enter meta description">{{ old('meta_description', $category->meta_description) }}</textarea>
                            @error('meta_description')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="col-md-6 mb-3">
                            <label>Description</label>
                            <textarea name="category_description" class="form-control" placeholder="Enter description">{{ old('category_description', $category->category_description) }}</textarea>
                            @error('category_description')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Display Order -->
                        <div class="col-md-6 mb-3">
                            <label>Display Order</label>
                            <input type="number" name="display_order" class="form-control" placeholder="Enter display order" value="{{ old('display_order', $category->display_order) }}">
                            @error('display_order')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="is_active" class="form-control">
                                <option value="">--Select Status--</option>
                                <option value="1" {{ old('is_active', $category->is_active) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active', $category->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('is_active')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Category Image -->
                        <div class="col-md-6 mb-3">
                            <label>Category Image</label>
                            <input type="file" name="category_image" class="form-control">
                            @if($category->category_image)
                            <img src="{{ asset($category->category_image) }}" alt="Category Image" width="100" class="mt-2">
                            @endif
                            @error('category_image')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
            <x-app.footer />
        </div>
    </main>
</x-app-layout>