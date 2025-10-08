<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Coupons" subtitle="Edit New Coupon" titleUrl="{{ route('coupons.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Edit Coupon</h4>
                <form action="{{ route('coupons.update', $coupon->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">

                        <!-- Coupon Code -->
                        <div class="col-md-6 mb-3">
                            <label>Coupon Code</label>
                            <input type="text" name="coupon_code" class="form-control" placeholder="Enter Coupon Code" value="{{ old('coupon_code', $coupon->coupon_code) }}">
                            @error('coupon_code')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="col-md-6 mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" placeholder="Enter coupon description">{{ old('description', $coupon->description) }}</textarea>
                            @error('description')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Discount Type -->
                        <div class="col-md-6 mb-3">
                            <label>Discount Type</label>
                            <select name="discount_type" class="form-control">
                                <option value="">-- Select Discount Type --</option>
                                @foreach(['Flat','Percent','Free Shipping'] as $type)
                                <option value="{{ $type }}" {{ old('discount_type', $coupon->discount_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('discount_type')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Discount Value -->
                        <div class="col-md-6 mb-3">
                            <label>Discount Value</label>
                            <input type="number" step="0.01" name="discount_value" class="form-control" placeholder="Enter Discount Value" value="{{ old('discount_value', $coupon->discount_value) }}">
                            @error('discount_value')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Minimum Spend -->
                        <div class="col-md-6 mb-3">
                            <label>Minimum Spend</label>
                            <input type="number" step="0.01" name="min_spend" class="form-control" placeholder="Enter Minimum Spend" value="{{ old('min_spend', $coupon->min_spend) }}">
                            @error('min_spend')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Maximum Spend -->
                        <div class="col-md-6 mb-3">
                            <label>Maximum Spend</label>
                            <input type="number" step="0.01" name="max_spend" class="form-control" placeholder="Enter Maximum Spend" value="{{ old('max_spend', $coupon->max_spend) }}">
                            @error('max_spend')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Start Date -->
                        <div class="col-md-6 mb-3">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($coupon->start_date)->format('Y-m-d')) }}">
                            @error('start_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- End Date -->
                        <div class="col-md-6 mb-3">
                            <label>End Date</label>
                            <input type="date"
                                name="end_date"
                                class="form-control"
                                value="{{ old('end_date', optional($coupon->end_date)->format('Y-m-d')) }}">
                            @error('end_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Usage Limit -->
                        <div class="col-md-6 mb-3">
                            <label>Usage Limit (Total)</label>
                            <input type="number" name="usage_limit" class="form-control" placeholder="Enter Usage Limit" value="{{ old('usage_limit', $coupon->usage_limit) }}">
                            @error('usage_limit')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Usage Limit Per User -->
                        <div class="col-md-6 mb-3">
                            <label>Usage Limit Per User</label>
                            <input type="number" name="usage_limit_per_user" class="form-control" placeholder="Enter Usage Limit Per User" value="{{ old('usage_limit_per_user', $coupon->usage_limit_per_user) }}">
                            @error('usage_limit_per_user')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Create Coupon</button>
                </form>
            </div>
            <x-app.footer />
        </div>
    </main>
</x-app-layout>