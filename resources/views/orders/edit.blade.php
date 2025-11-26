<x-app-layout>
    <style>
        /* Checkbox */
        .product-card .form-check-input {
            width: 22px;
            height: 22px;
            border: 2px solid #adb5bd;
            background-color: #fff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .product-card .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
            box-shadow: 0 0 5px rgba(13, 110, 253, 0.6);
        }

        /* Card styling */
        .product-selectable {
            border-radius: 16px;
            background: #fff;
            transition: all 0.25s ease;
        }

        .product-selectable:hover {
            /* transform: translateY(-6px); */
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        /* Selected card highlight */
        .product-card.selected .card {
            border: 2px solid #0d6efd !important;
            box-shadow: 0 0 15px rgba(13, 110, 253, 0.25);
            background: linear-gradient(180deg, #f0f6ff 0%, #ffffff 100%);
            /* transform: translateY(-4px); */
        }

        /* Image hover zoom */
        .product-card img {
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        .product-card:hover img {
            transform: scale(1.15);
        }

        /* Modal body smooth scroll */
        .modal-body {
            max-height: 70vh;
            overflow-y: auto;
            padding-inline: 1.5rem;
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 3px;
        }

        .modal-body::-webkit-scrollbar-track {
            background-color: transparent;
        }

        /* Search input group */
        .modal-header .input-group {
            max-width: 400px;
            margin: 0 auto;
        }

        .modal-header .form-control:focus {
            box-shadow: none;
        }
    </style>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Orders" subtitle="Edit Order" titleUrl="{{ route('orders.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Edit Order</h4>
                <form action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <!-- Customer -->
                        <div class="col-md-6 mb-3">
                            <label for="user_id">Customer</label>
                            <select name="user_id" class="form-control">
                                <option value="">-- Select Customer --</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $order->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->first_name }} {{ $user->last_name }} ({{ $user->email }})
                                </option>
                                @endforeach
                            </select>
                            @error('user_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Products Selection -->
                        <div class="col-md-12 mb-3">
                            <label>Products</label>
                            <div class="input-group">
                                <input type="text" id="selected-products" class="form-control" placeholder="Select products" readonly>
                                <button type="button" class="btn btn-outline-primary mb-0" data-bs-toggle="modal" data-bs-target="#productModal">
                                    Select Products
                                </button>
                            </div>
                            <input type="hidden" name="products" id="products-input">
                            @error('products') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">-- Select Status --</option>
                                @foreach(['Pending','Processing','Shipped','Delivered','Cancelled','Refunded'] as $status)
                                <option value="{{ $status }}" {{ old('status', $order->status) == $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                            @error('status') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Payment Status -->
                        <div class="col-md-6 mb-3">
                            <label>Payment Status</label>
                            <select name="payment_status" class="form-control">
                                <option value="">-- Select Payment Status --</option>
                                @foreach(['Paid','Unpaid','Failed','COD'] as $payment)
                                <option value="{{ $payment }}" {{ old('payment_status', $order->payment_status) == $payment ? 'selected' : '' }}>{{ $payment }}</option>
                                @endforeach
                            </select>
                            @error('payment_status') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!-- Total Amount -->
                        <div class="col-md-6 mb-3">
                            <label>Subtotal (₹)</label>
                            <input type="text" id="display-amount" class="form-control" value="{{ $order->amount }}" readonly>
                            <input type="hidden" name="amount" id="amount" value="{{ $order->amount }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Coupon Code</label>
                            <div class="input-group">
                                <input type="text" id="coupon_code" class="form-control" placeholder="Enter Coupon Code">
                                <button type="button" id="apply-coupon" class="btn btn-primary mb-0">Apply</button>
                            </div>
                            <small id="coupon-message" class="text-success d-block mt-1"></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Discount (₹)</label>
                            <input type="text" id="display-discount" class="form-control" value="{{ $order->discount }}" readonly>
                            <input type="hidden" name="discount" id="discount" value="{{ $order->discount }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Final Total (₹)</label>
                            <input type="text" id="display-total" class="form-control fw-bold text-primary" value="{{ $order->total_amount }}" readonly>
                            <input type="hidden" name="total_amount" id="total_amount" value="{{ $order->total_amount }}">
                        </div>

                        <!-- Billing Address -->
                        <h6 class="mt-3 mb-2">Billing Address</h6>
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" name="billing_name" class="form-control" placeholder="Enter Billing Name" value="{{ old('billing_name', $order->billing_name) }}">
                            @error('billing_name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Phone</label>
                            <input type="text" name="billing_phone" maxlength="10" pattern="[0-9]{10}" class="form-control" placeholder="Enter Billing Phone" value="{{ old('billing_phone', $order->billing_phone) }}">
                            @error('billing_phone') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Street Address</label>
                            <input type="text" name="billing_street" class="form-control" placeholder="Enter Billing Street Address" value="{{ old('billing_street', $order->billing_street) }}">
                            @error('billing_street') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>City</label>
                            <input type="text" name="billing_city" class="form-control" placeholder="Enter Billing City" value="{{ old('billing_city', $order->billing_city) }}">
                            @error('billing_city') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Postal Code</label>
                            <input type="text" name="billing_pincode" class="form-control" placeholder="Enter Billing Postal Code" value="{{ old('billing_pincode', $order->billing_pincode) }}">
                            @error('billing_pincode') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>State</label>
                            <input type="text" name="billing_state" class="form-control" placeholder="Enter Billing State" value="{{ old('billing_state', $order->billing_state) }}">
                            @error('billing_state') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Country</label>
                            <input type="text" name="billing_country" class="form-control" placeholder="Enter Billing Country" value="{{ old('billing_country', 'India') }}">
                            @error('billing_country') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Shipping Address -->
                        <h6 class="mt-3 mb-2">Shipping Address</h6>
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" name="shipping_name" class="form-control" placeholder="Enter Shipping Name" value="{{ old('shipping_name', $order->shipping_name) }}">
                            @error('shipping_name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Phone</label>
                            <input type="text" name="shipping_phone" maxlength="10" pattern="[0-9]{10}" class="form-control" placeholder="Enter Shipping Phone" value="{{ old('shipping_phone', $order->shipping_phone) }}">
                            @error('shipping_phone') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Street Address</label>
                            <input type="text" name="shipping_street" class="form-control" placeholder="Enter Shipping Street Address" value="{{ old('shipping_street', $order->shipping_street) }}">
                            @error('shipping_street') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>City</label>
                            <input type="text" name="shipping_city" class="form-control" placeholder="Enter Shipping City" value="{{ old('shipping_city', $order->shipping_city) }}">
                            @error('shipping_city') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Postal Code</label>
                            <input type="text" name="shipping_pincode" class="form-control" placeholder="Enter Shipping Postal Code" value="{{ old('shipping_pincode', $order->shipping_pincode) }}">
                            @error('shipping_pincode') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>State</label>
                            <input type="text" name="shipping_state" class="form-control" placeholder="Enter Shipping State" value="{{ old('shipping_state', $order->shipping_state) }}">
                            @error('shipping_state') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Country</label>
                            <input type="text" name="shipping_country" class="form-control" placeholder="Enter Shipping Country" value="{{ old('shipping_country', 'India') }}">
                            @error('shipping_country') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Payment Method & Shipping Method -->
                        <div class="mb-3">
                            <label>Payment Method</label>
                            <select name="payment_method" id="PaymnetMethodSelect" class="form-control" required>
                                <option value="">Select Payment Method</option>
                                @foreach($gateways as $key => $gateway)
                                <option value="{{ $gateway->id }}" {{ old('gateway_id', $order->payment_method) == $gateway->id ? 'selected' : '' }}>
                                    {{ $gateway->name ?? $gateway->email }}
                                </option>
                                @endforeach
                            </select>
                            @error('payment_method')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Shipping Method</label>
                            <select name="shipping_method" class="form-control">
                                <option value="">-- Select Shipping Method --</option>
                                @foreach($shippingCharges as $method => $charge)
                                <option value="{{ $method }}" {{ old('shipping_method', $order->shipping_method) == $method ? 'selected' : '' }}>{{ $method }} ({{ $charge }} ₹)</option>
                                @endforeach
                            </select>
                            @error('shipping_method')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Shipping Charges (₹)</label>
                            <input type="number" step="0.01" name="shipping_charge" min="0" placeholder="Enter Shipping Charges" id="shipping_charge" class="form-control" value="{{ old('shipping_charge', $order->shipping_charge) }}">
                            @error('shipping_charge') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Tracking Number -->
                        <div class="col-md-6 mb-3">
                            <label>Tracking Number</label>
                            <input type="text" name="tracking_number" class="form-control" placeholder="Enter Tracking Number" value="{{ old('tracking_number', $order->tracking_number) }}">
                            @error('tracking_number') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Order Notes -->
                        <div class="col-md-12 mb-3">
                            <label>Order Notes</label>
                            <textarea name="order_notes" class="form-control" placeholder="Enter Order Notes">{{ old('order_notes', $order->order_notes) }}</textarea>
                            @error('order_notes') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                    </div>
                    <button type="submit" class="btn btn-primary">Create Order</button>
                </form>
            </div>
            <!-- Product Modal -->
            <div class="modal fade" style="z-index: 1000000;" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow-lg rounded-4">

                        <!-- Header with Search -->
                        <div class="modal-header border-0 bg-light py-3">
                            <div class="input-group shadow-sm rounded-pill overflow-hidden w-100">
                                <span class="input-group-text bg-white border-0 ps-3">
                                    <i class="bi bi-search text-muted"></i>
                                </span>
                                <input type="text" id="product-search" class="form-control border-0 shadow-none" placeholder="Search products by name or SKU...">
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="modal-body bg-body-tertiary py-4">
                            <div class="row g-4" id="product-list">
                                @foreach($products as $product)
                                <div class="col-6 col-sm-4 col-md-3 col-lg-2 product-card" data-name="{{ strtolower($product->name) }}" data-sku="{{ strtolower($product->sku) }}">
                                    <div class="card product-selectable border-0 shadow-sm h-100 position-relative overflow-hidden" style="cursor:pointer; transition: all 0.25s ease;">
                                        <!-- Checkbox overlay -->
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <input class="form-check-input select-product" type="checkbox" value="{{ $product->id }}">
                                        </div>
                                        <!-- Image -->
                                        <div class="ratio ratio-1x1 bg-light">
                                            <img src="{{ $product->product_image ?? 'https://test.finsova.in/images/no-image.png' }}"
                                                class="card-img-top object-fit-cover p-2 rounded-3"
                                                alt="{{ $product->name }}">
                                        </div>
                                        <!-- Card Body -->
                                        <div class="card-body text-center d-flex flex-column px-3 pb-3 pt-2">
                                            <h6 class="card-title mb-1 fw-semibold text-truncate" title="{{ $product->name }}">{{ $product->name }}</h6>
                                            <p class="text-muted small mb-1 text-truncate">SKU: {{ $product->sku }}</p>
                                            <p class="fw-bold text-primary mb-2 small product-price" data-price="{{ $product->sale_price }}">₹{{ number_format($product->sale_price, 2) }}</p>
                                            <div class="input-group input-group-sm justify-content-center mt-auto">
                                                <button class="btn btn-outline-secondary decrement px-2 m-0">−</button>
                                                <input type="number" class="form-control text-center quantity" value="1" min="1" style="width:55px;">
                                                <button class="btn btn-outline-secondary increment px-2 m-0">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="modal-footer border-0 bg-light py-3">
                            <button type="button" id="add-products" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold" data-bs-dismiss="modal">
                                <i class="bi bi-plus-circle me-1"></i> Add Selected Products
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <x-app.footer />
        </div>
    </main>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // --- Prefill selected products when editing ---
            const existingProducts = @json($order -> products ? json_decode($order -> products, true) : []);
            if (Array.isArray(existingProducts) && existingProducts.length > 0) {
                existingProducts.forEach(item => {
                    const checkbox = document.querySelector(`.select-product[value="${item.id}"]`);
                    if (checkbox) {
                        const card = checkbox.closest(".product-card");
                        const quantityInput = card.querySelector(".quantity");
                        quantityInput.value = item.quantity; // set saved quantity
                        checkbox.checked = true;
                        card.classList.add("selected");
                    }
                });
            }
            const searchInput = document.getElementById("product-search");
            const shippingMethod = document.querySelector("select[name='shipping_method']");
            const shippingChargeInput = document.getElementById("shipping_charge");
            const amountInput = document.getElementById("amount");
            const discountInput = document.getElementById("discount");
            const totalInput = document.getElementById("total_amount");

            const displayAmount = document.getElementById("display-amount");
            const displayDiscount = document.getElementById("display-discount");
            const displayTotal = document.getElementById("display-total");
            const productsInput = document.getElementById("products-input");
            const selectedProductsInput = document.getElementById("selected-products");

            // --- 1. Filter products by search ---
            searchInput.addEventListener("keyup", function() {
                const term = searchInput.value.toLowerCase();
                document.querySelectorAll("#product-list .product-card").forEach(card => {
                    const name = card.dataset.name;
                    const sku = card.dataset.sku;
                    card.style.display = (name.includes(term) || sku.includes(term)) ? "block" : "none";
                });
            });

            // --- 2. Handle product card interactions ---
            document.querySelectorAll(".product-card").forEach(card => {
                const incrementBtn = card.querySelector(".increment");
                const decrementBtn = card.querySelector(".decrement");
                const quantityInput = card.querySelector(".quantity");
                const checkbox = card.querySelector(".select-product");

                incrementBtn.addEventListener("click", e => {
                    e.stopPropagation();
                    quantityInput.value = parseInt(quantityInput.value) + 1;
                });

                decrementBtn.addEventListener("click", e => {
                    e.stopPropagation();
                    if (parseInt(quantityInput.value) > 1) {
                        quantityInput.value = parseInt(quantityInput.value) - 1;
                    }
                });

                card.addEventListener("click", e => {
                    if (e.target === checkbox) return;
                    checkbox.checked = !checkbox.checked;
                    card.classList.toggle("selected", checkbox.checked);
                });

                checkbox.addEventListener("change", () => {
                    card.classList.toggle("selected", checkbox.checked);
                });
            });

            // --- 3. Calculate total (used multiple times) ---
            function calculateTotal() {
                let productTotal = 0;
                const selected = [];
                const selectedNames = [];

                document.querySelectorAll(".select-product:checked").forEach(checkbox => {
                    const card = checkbox.closest(".product-card");
                    const productId = checkbox.value;
                    const quantity = parseInt(card.querySelector(".quantity").value);
                    const price = parseFloat(card.querySelector(".product-price").dataset.price);
                    const productName = card.querySelector(".card-title").textContent;

                    selected.push({
                        id: productId,
                        quantity
                    });
                    selectedNames.push(`${productName} x${quantity}`);
                    productTotal += price * quantity;
                });

                const shippingCharge = parseFloat(shippingChargeInput.value) || 0;
                const discount = parseFloat(discountInput.value) || 0;

                const totalAmount = productTotal - discount + shippingCharge;

                // Update hidden + display fields
                productsInput.value = JSON.stringify(selected);
                selectedProductsInput.value = selectedNames.join(", ");

                amountInput.value = productTotal.toFixed(2);
                discountInput.value = discount.toFixed(2);
                totalInput.value = totalAmount.toFixed(2);

                displayAmount.value = productTotal.toFixed(2);
                displayDiscount.value = discount.toFixed(2);
                displayTotal.value = totalAmount.toFixed(2);
            }

            const applyCouponBtn = document.getElementById("apply-coupon");
            const couponInput = document.getElementById("coupon_code");
            const couponMsg = document.getElementById("coupon-message");

            applyCouponBtn.addEventListener("click", function() {
                const coupon = couponInput.value.trim();
                const totalAmount = parseFloat(document.querySelector("input[name='total_amount']").value) || 0;
                const products = JSON.parse(document.getElementById("products-input").value || "[]");

                if (!coupon) {
                    couponMsg.textContent = "Please enter a coupon code.";
                    couponMsg.className = "text-danger";
                    return;
                }

                fetch("{{ route('coupons.validate') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            coupon_code: coupon,
                            total_amount: totalAmount,
                            products: products
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            couponMsg.textContent = data.message;
                            couponMsg.className = "text-success";

                            discountInput.value = parseFloat(data.discount).toFixed(2);
                            totalInput.value = parseFloat(data.final_total).toFixed(2);

                            displayDiscount.value = discountInput.value;
                            displayTotal.value = totalInput.value;
                        } else {
                            couponMsg.textContent = data.message;
                            couponMsg.className = "text-danger";
                            discountInput.value = 0;
                            displayDiscount.value = "0.00";
                            calculateTotal();
                        }
                    })
                    .catch(() => {
                        couponMsg.textContent = "Error applying coupon.";
                        couponMsg.className = "text-danger";
                    });
            });

            // --- 4. When "Add Products" clicked ---
            document.getElementById("add-products").addEventListener("click", calculateTotal);
            const SHIPPING_CHARGES = @json($shippingCharges);
            // --- 5. Recalculate when shipping changes ---
            shippingMethod.addEventListener("change", function() {
                const selectedMethod = this.value;
                const charge = SHIPPING_CHARGES[selectedMethod] ?? 0; // fallback to 0 if not found
                shippingChargeInput.value = charge;
                calculateTotal();
            });

            // --- 6. Recalculate when shipping charge manually edited ---
            shippingChargeInput.addEventListener("input", calculateTotal);
            calculateTotal();
        });
    </script>
</x-app-layout>