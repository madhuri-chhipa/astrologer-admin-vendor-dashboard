<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Edit Order</h4>
                <form action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">

                        <!-- Order ID -->
                        <div class="col-md-6 mb-3">
                            <label>Order ID</label>
                            <input type="text" name="order_id" class="form-control" placeholder="Enter Order ID" value="{{ old('order_id', $order->order_id) }}">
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
                                    {{ old('user_id', $order->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                                @endforeach
                            </select>
                            @error('user_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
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
                                <option value="{{ $payment }}" {{ old('payment_status', $order->payment_status) == $payment ? 'selected' : '' }}>{{ $payment }}</option>
                                @endforeach
                            </select>
                            @error('payment_status')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Total Amount -->
                        <div class="col-md-6 mb-3">
                            <label>Total Amount</label>
                            <input type="number" step="0.01" name="total_amount" class="form-control" placeholder="Enter Total Amount" value="{{ old('total_amount', $order->total_amount) }}">
                            @error('total_amount')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Billing Address -->
                        <div class="col-md-6 mb-3">
                            <label>Billing Address</label>
                            <textarea name="billing_address" class="form-control" placeholder="Enter Billing Address">{{ old('billing_address', $order->billing_address) }}</textarea>
                            @error('billing_address')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Shipping Address -->
                        <div class="col-md-6 mb-3">
                            <label>Shipping Address</label>
                            <textarea name="shipping_address" class="form-control" placeholder="Enter Shipping Address">{{ old('shipping_address', $order->shipping_address) }}</textarea>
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
                                <option value="{{ $method }}" {{ old('payment_method', $order->payment_method) == $method ? 'selected' : '' }}>{{ $method }}</option>
                                @endforeach
                            </select>
                            @error('payment_method')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Shipping Method -->
                        <div class="col-md-6 mb-3">
                            <label>Shipping Method</label>
                            <input type="text" name="shipping_method" class="form-control" placeholder="Enter Shipping Method" value="{{ old('shipping_method', $order->shipping_method) }}">
                            @error('shipping_method')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tracking Number -->
                        <div class="col-md-6 mb-3">
                            <label>Tracking Number</label>
                            <input type="text" name="tracking_number" class="form-control" placeholder="Enter Tracking Number" value="{{ old('tracking_number', $order->tracking_number) }}">
                            @error('tracking_number')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Order Notes -->
                        <div class="col-md-12 mb-3">
                            <label>Order Notes</label>
                            <textarea name="order_notes" class="form-control" placeholder="Enter Order Notes">{{ old('order_notes', $order->order_notes) }}</textarea>
                            @error('order_notes')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">Create Order</button>
                </form>
            </div>
            <x-app.footer />
        </div>
    </main>
</x-app-layout>,