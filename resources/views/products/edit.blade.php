<x-app-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* Dropzone container */
        .custom-dropzone {
            background: #fafafa;
            border: 2px dashed #cfcfcf !important;
            border-radius: 10px;
            transition: all 0.3s ease-in-out;
        }

        .custom-dropzone:hover {
            background: #f0f8ff;
            border-color: #007bff !important;
        }

        /* Message in center */
        .custom-dropzone .dz-message {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 150px;
            margin: 0;
        }

        /* Upload icon */
        .upload-icon i {
            font-size: 2.5rem;
            color: #007bff;
        }

        /* Horizontal layout for previews */
        #product-dropzone {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-start;
            align-items: flex-start;
        }

        /* Preview cards */
        #product-dropzone .dz-preview {
            width: 110px !important;
            height: 110px !important;
            margin: 5px;
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            background: #fff;
        }

        /* Image container */
        #product-dropzone .dz-image {
            width: 100%;
            height: 100%;
            border-radius: 10px;
            overflow: hidden;
        }

        /* Remove ❌ icon */
        #product-dropzone .dz-remove {
            position: absolute;
            top: 4px;
            right: 6px;
            width: 20px;
            height: 20px;
            background: rgba(0, 0, 0, 0.6);
            color: #fff !important;
            border: none;
            border-radius: 50%;
            text-align: center;
            line-height: 20px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none !important;
        }

        #product-dropzone .dz-remove::before {
            content: "×";
        }

        #product-dropzone .dz-remove:hover {
            background: #dc3545;
        }

        /* Completely hide Dropzone default controls */
        #product-dropzone .dz-error-message,
        #product-dropzone .dz-success-mark,
        #product-dropzone .dz-error-mark,
        #product-dropzone .dz-progress,
        #product-dropzone .dz-details,
        #product-dropzone .dz-filename,
        #product-dropzone .dz-size {
            display: none !important;
        }

        /* Hover effect */
        #product-dropzone .dz-preview:hover {
            transform: scale(1.03);
            transition: 0.2s ease-in-out;
        }
    </style>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Products" subtitle="Edit New Product" titleUrl="{{ route('products.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Edit Product</h4>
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

                        <!-- Tags -->
                        <div class="col-md-6 mb-3">
                            <label>Tags</label>
                            <input type="text" name="tags" class="form-control" placeholder="Enter product tags (comma separated)" value="{{ old('tags', $product->tags) }}">
                            @error('tags')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Meta Tags -->
                        <div class="col-md-6 mb-3">
                            <label>Meta Tags</label>
                            <input type="text" name="meta_tags" class="form-control" placeholder="Enter meta tags (comma separated)" value="{{ old('meta_tags', $product->meta_tags) }}">
                            @error('meta_tags')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Meta Keywords -->
                        <div class="col-md-6 mb-3">
                            <label>Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" placeholder="Enter meta keywords (comma separated)" value="{{ old('meta_keywords', $product->meta_keywords) }}">
                            @error('meta_keywords')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Product Image -->
                        <div class="col-md-6 mb-3">
                            <label>Product Image</label>
                            <input type="file" name="product_image" class="form-control" placeholder="Choose product image" value="{{ old('product_image', $product->product_image) }}">
                            @if($product->product_image && file_exists(public_path(parse_url($product->product_image, PHP_URL_PATH))))
                            <div class="mt-2">
                                <img src="{{ asset(parse_url($product->product_image, PHP_URL_PATH)) }}" alt="Product Image" width="100">
                            </div>
                            @endif
                            @error('product_image')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Meta Description -->
                        <div class="col-md-12 mb-3">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3" placeholder="Enter meta description">{{ old('meta_description', $product->meta_description) }}</textarea>
                            @error('meta_description')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Is Featured -->
                        <div class="col-md-6 mb-3">
                            <label>Featured Product</label>
                            <select name="is_featured" class="form-control">
                                <option value="0" {{ old('is_featured', $product->is_featured) == 0 ? 'selected' : '' }}>No</option>
                                <option value="1" {{ old('is_featured', $product->is_featured) == 1 ? 'selected' : '' }}>Yes</option>
                            </select>
                            @error('is_featured')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Is Trending -->
                        <div class="col-md-6 mb-3">
                            <label>Trending Product</label>
                            <select name="is_trending" class="form-control">
                                <option value="0" {{ old('is_trending', $product->is_trending) == 0 ? 'selected' : '' }}>No</option>
                                <option value="1" {{ old('is_trending', $product->is_trending) == 1 ? 'selected' : '' }}>Yes</option>
                            </select>
                            @error('is_trending')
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
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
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
                                @php
                                $selectedCategoryId = old('category_id', $product->category_id);
                                @endphp
                                @foreach($subcategories[$selectedCategoryId] ?? [] as $subcat)
                                <option value="{{ $subcat->id }}" {{ old('subcategory_id', $product->subcategory_id) == $subcat->id ? 'selected' : '' }}>
                                    {{ $subcat->category_name }}
                                </option>
                                @endforeach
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

                        <!-- GST Slab -->
                        <div class="col-md-6 mb-3">
                            <label>GST Slab</label>
                            <select name="gst_slab" class="form-control">
                                <option value="">-- Select GST Slab --</option>
                                @foreach(['5', '12', '18', '28'] as $gst)
                                <option value="{{ $gst }}" {{ old('gst_slab', $product->gst_slab) == $gst ? 'selected' : '' }}>{{ $gst }}%</option>
                                @endforeach
                            </select>
                            @error('gst_slab')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Product Media Upload -->
                        <div class="col-md-12 mb-3">
                            <label>Product Media</label>
                            <div id="product-dropzone" class="dropzone custom-dropzone border rounded p-4 text-center">
                                <div class="dz-message needsclick">
                                    <div class="upload-icon mb-2">
                                        <i class="fas fa-cloud-upload-alt fa-2x text-primary"></i>
                                    </div>
                                    <h6 class="mb-0 text-secondary">Drag & drop files here or click to upload</h6>
                                </div>
                            </div>
                            <small class="form-text text-muted">
                                You can reorder images or videos by dragging them.
                            </small>
                            @error('images')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="hidden" name="images_order" id="images_order" value="{{ old('images_order', $product->images) }}">

                        <!-- Attributes -->
                        <!-- <div class="col-md-6 mb-3">
                            <label>Attributes (JSON)</label>
                            <textarea name="attributes" class="form-control" placeholder="Enter product attributes">{{-- old('attributes', $product->attributes) --}}</textarea>
                            <small class="text-muted">Example: color, size, material</small>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    <script>
        Dropzone.autoDiscover = false;

        var uploadedImages = [];

        // Load previous media if any
        @if($product -> images)
        uploadedImages = @json($product -> images);
        @endif

        var myDropzone = new Dropzone("#product-dropzone", {
            url: "{{ route('products.media.upload') }}",
            paramName: "file",
            maxFilesize: 10, // MB
            acceptedFiles: "image/*,video/*",
            addRemoveLinks: true,
            uploadMultiple: false,
            previewsContainer: "#product-dropzone",
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            init: function() {
                var dz = this;

                // Display existing media as mock files
                uploadedImages.forEach(function(path) {
                    var mockFile = {
                        name: path.split('/').pop(),
                        uploadedPath: path,
                        size: 12345
                    };
                    dz.emit("addedfile", mockFile);

                    // If video, show generic thumbnail or video icon
                    if (path.match(/\.(mp4|webm|ogg)$/i)) {
                        dz.emit("thumbnail", mockFile, "/path-to-video-icon.png");
                    } else {
                        dz.emit("thumbnail", mockFile, path);
                    }

                    dz.emit("complete", mockFile);
                    mockFile.previewElement.dropzoneFile = mockFile;
                    mockFile.previewElement.classList.add('dz-success');
                });

                // On new file upload success
                dz.on("success", function(file, response) {
                    file.uploadedPath = response.path;
                    uploadedImages.push(response.path);
                    file.previewElement.dropzoneFile = file;
                    updateImageOrder();
                });

                // Remove file
                dz.on("removedfile", function(file) {
                    uploadedImages = uploadedImages.filter(img => img !== file.uploadedPath);
                    updateImageOrder();
                });
            }
        });

        // Enable drag-and-drop sorting with SortableJS
        new Sortable(document.querySelector("#product-dropzone"), {
            animation: 150,
            ghostClass: "sortable-ghost",
            draggable: ".dz-preview",
            onEnd: function() {
                let newOrder = [];
                myDropzone.element.querySelectorAll(".dz-preview").forEach(preview => {
                    if (preview.dropzoneFile && preview.dropzoneFile.uploadedPath) {
                        newOrder.push(preview.dropzoneFile.uploadedPath);
                    }
                });
                uploadedImages = newOrder;
                updateImageOrder();
            }
        });

        // Update hidden input with final order
        function updateImageOrder() {
            document.getElementById("images_order").value = JSON.stringify(uploadedImages);
        }
    </script>
</x-app-layout>