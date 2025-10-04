<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .product-card .form-check-input {
            width: 22px;
            height: 22px;
            border: 2px solid #007bff;
            background-color: white;
            z-index: 10;
        }

        /* Highlight selected card */
        .product-card.selected {
            border: 2px solid #007bff;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
        }

        /* Ensure checkbox is above image */
        .product-card .position-absolute {
            z-index: 20;
        }
    </style>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Add New Order</h4>
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <!-- Order ID -->
                        <div class="col-md-6 mb-3">
                            <label>Order ID</label>
                            <input type="text" name="order_id" class="form-control" placeholder="Enter Order ID" value="{{ old('order_id') }}">
                            @error('order_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- User -->
                        <div class="col-md-6 mb-3">
                            <label for="user_id">Customer</label>
                            <select name="user_id" class="form-control">
                                <option value="">-- Select Customer --</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                                @endforeach
                            </select>
                            @error('user_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Products Selection -->
                        <div class="col-md-12 mb-3">
                            <label>Products</label>
                            <div class="input-group">
                                <input type="text" id="selected-products" class="form-control" placeholder="Select products" readonly>
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#productModal">
                                    Select Products
                                </button>
                            </div>
                            <input type="hidden" name="products" id="products-input">
                            @error('products')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">-- Select Status --</option>
                                @foreach(['Pending','Processing','Shipped','Delivered','Cancelled','Refunded'] as $status)
                                <option value="{{ $status }}" {{ old('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                            @error('status')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Payment Status -->
                        <div class="col-md-6 mb-3">
                            <label>Payment Status</label>
                            <select name="payment_status" class="form-control">
                                <option value="">-- Select Payment Status --</option>
                                @foreach(['Paid','Unpaid','Failed','COD'] as $payment)
                                <option value="{{ $payment }}" {{ old('payment_status') == $payment ? 'selected' : '' }}>{{ $payment }}</option>
                                @endforeach
                            </select>
                            @error('payment_status')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Total Amount -->
                        <div class="col-md-6 mb-3">
                            <label>Total Amount</label>
                            <input type="number" step="0.01" name="total_amount" class="form-control" placeholder="Enter Total Amount" value="{{ old('total_amount') }}">
                            @error('total_amount')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Billing Address -->
                        <div class="col-md-6 mb-3">
                            <label>Billing Address</label>
                            <textarea name="billing_address" class="form-control" placeholder="Enter Billing Address">{{ old('billing_address') }}</textarea>
                            @error('billing_address')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Shipping Address -->
                        <div class="col-md-6 mb-3">
                            <label>Shipping Address</label>
                            <textarea name="shipping_address" class="form-control" placeholder="Enter Shipping Address">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Payment Method -->
                        <div class="col-md-6 mb-3">
                            <label>Payment Method</label>
                            <select name="payment_method" class="form-control">
                                <option value="">-- Select Payment Method --</option>
                                @foreach(['Card','UPI','COD','Wallet'] as $method)
                                <option value="{{ $method }}" {{ old('payment_method') == $method ? 'selected' : '' }}>{{ $method }}</option>
                                @endforeach
                            </select>
                            @error('payment_method')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Shipping Method -->
                        <div class="col-md-6 mb-3">
                            <label>Shipping Method</label>
                            <input type="text" name="shipping_method" class="form-control" placeholder="Enter Shipping Method" value="{{ old('shipping_method') }}">
                            @error('shipping_method')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tracking Number -->
                        <div class="col-md-6 mb-3">
                            <label>Tracking Number</label>
                            <input type="text" name="tracking_number" class="form-control" placeholder="Enter Tracking Number" value="{{ old('tracking_number') }}">
                            @error('tracking_number')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Order Notes -->
                        <div class="col-md-12 mb-3">
                            <label>Order Notes</label>
                            <textarea name="order_notes" class="form-control" placeholder="Enter Order Notes">{{ old('order_notes') }}</textarea>
                            @error('order_notes')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">Create Order</button>
                </form>
            </div>
            <!-- Product Modal -->
            <div class="modal fade" style="z-index: 1000000;" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Select Products</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">

                            <!-- Search / Filter -->
                            <div class="mb-3">
                                <input type="text" id="product-search" class="form-control" placeholder="Search products by name or SKU">
                            </div>

                            <!-- Product cards -->
                            <div class="row" id="product-list">
                                @foreach($products as $product)
                                <div class="col-md-3 mb-3 product-card" data-name="{{ strtolower($product->name) }}" data-sku="{{ strtolower($product->sku) }}">
                                    <div class="card h-100 position-relative product-selectable" style="cursor:pointer;">

                                        <!-- Checkbox overlay at top-right -->
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <input class="form-check-input select-product" type="checkbox" value="{{ $product->id }}">
                                        </div>

                                        <!-- Product Image -->
                                        @if($product->product_image)
                                        <img src="{{ $product->product_image }}" class="card-img-top product-image" alt="{{ $product->name }}" style="height:150px; object-fit:cover;">
                                        @else
                                        <img src="https://test.finsova.in/images/no-image.png" class="card-img-top product-image" alt="No Image" style="height:150px; object-fit:cover;">
                                        @endif

                                        <div class="card-body d-flex flex-column">
                                            <h6 class="card-title">{{ $product->name }}</h6>
                                            <p class="mb-1">SKU: {{ $product->sku }}</p>
                                            <p class="mb-2">Price: ₹{{ $product->sale_price }}</p>

                                            <!-- Quantity selector -->
                                            <div class="d-flex align-items-center mt-auto mb-0">
                                                <button type="button" class="m-0 btn btn-sm btn-outline-secondary me-1 decrement">-</button>
                                                <input type="number" class="m-0 form-control text-center quantity" value="1" min="1">
                                                <button type="button" class="m-0 btn btn-sm btn-outline-secondary ms-1 increment">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="add-products" class="btn btn-primary" data-bs-dismiss="modal">Add Selected Products</button>
                        </div>
                    </div>
                </div>
            </div>

            <x-app.footer />
        </div>
    </main>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Search / Filter products
            const searchInput = document.getElementById("product-search");
            searchInput.addEventListener("keyup", function() {
                const term = searchInput.value.toLowerCase();
                document.querySelectorAll("#product-list .product-card").forEach(card => {
                    const name = card.dataset.name;
                    const sku = card.dataset.sku;
                    if (name.includes(term) || sku.includes(term)) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });

            // Increment / Decrement quantity
            document.querySelectorAll(".product-card").forEach(card => {
                const incrementBtn = card.querySelector(".increment");
                const decrementBtn = card.querySelector(".decrement");
                const quantityInput = card.querySelector(".quantity");
                const checkbox = card.querySelector(".select-product");

                incrementBtn.addEventListener("click", () => {
                    quantityInput.value = parseInt(quantityInput.value) + 1;
                });

                decrementBtn.addEventListener("click", () => {
                    if (parseInt(quantityInput.value) > 1) {
                        quantityInput.value = parseInt(quantityInput.value) - 1;
                    }
                });

                // Click anywhere on card or image
                card.addEventListener("click", function(e) {
                    // Prevent double toggling if clicked directly on checkbox
                    if (e.target === checkbox) return;
                    checkbox.checked = !checkbox.checked;
                    card.classList.toggle("selected", checkbox.checked);
                });

                // Click on checkbox also toggles selected class
                checkbox.addEventListener("change", function() {
                    card.classList.toggle("selected", checkbox.checked);
                });
            });

            // Add selected products to form
            document.getElementById("add-products").addEventListener("click", () => {
                const selected = [];
                const selectedNames = [];

                document.querySelectorAll(".select-product:checked").forEach(checkbox => {
                    const card = checkbox.closest(".product-card");
                    const productId = checkbox.value;
                    const quantity = card.querySelector(".quantity").value;
                    const productName = card.querySelector(".card-title").textContent;

                    selected.push({
                        id: productId,
                        quantity: quantity
                    });
                    selectedNames.push(productName + " x" + quantity);
                });

                document.getElementById("products-input").value = JSON.stringify(selected);
                document.getElementById("selected-products").value = selectedNames.join(", ");
            });
        });
    </script>
</x-app-layout>