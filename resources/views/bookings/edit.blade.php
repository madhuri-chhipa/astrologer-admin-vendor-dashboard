<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Bookings" subtitle="Edit Booking" titleUrl="{{ route('bookings.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Edit Booking</h4>

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- User -->
                        <div class="mb-3">
                            <label>User</label>
                            <select name="user_id" class="form-control" required>
                                <option value="">Select User</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $booking->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name ?? $user->email }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Astrologer -->
                        <div class="mb-3">
                            <label>Astrologer</label>
                            <select name="astrologer_id" id="astrologerSelect" class="form-control" required>
                                <option value="">Select Astrologer</option>
                                @foreach($astrologers as $astro)
                                <option value="{{ $astro->id }}" {{ old('astrologer_id', $booking->astrologer_id) == $astro->id ? 'selected' : '' }}>
                                    {{ $astro->name ?? $astro->email }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="mb-3">
                            <label>Date</label>
                            <input type="date" name="date" id="dateSelect" class="form-control" value="{{ old('date', $booking->date->format('Y-m-d')) }}" required>
                        </div>

                        <!-- Slots -->
                        <div class="mb-3">
                            <label>Available Time Slots</label>
                            <div id="timeSlots" class="d-flex flex-wrap gap-2"></div>
                        </div>

                        <!-- Hidden slots array -->
                        <input type="hidden" name="slots" id="slots" value="{{ old('slots', $booking->slots ?? '[]') }}">

                        <!-- Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount</label>
                            <input type="number" id="amount" class="form-control" placeholder="Auto-calculated" value="{{ old('amount', $booking->amount) }}" readonly>
                        </div>

                        <!-- Coupon Code -->
                        <div class="col-md-6 mb-3">
                            <label>Coupon Code</label>
                            <div class="input-group">
                                <input type="text" id="coupon_code" class="form-control" placeholder="Enter Coupon Code" value="{{ old('coupon_code', $booking->coupon_code ?? '') }}">
                                <button type="button" id="apply-coupon" class="btn btn-primary mb-0">Apply</button>
                            </div>
                            <small id="coupon-message" class="d-block mt-2"></small>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-3">
                            <label>Payment Method</label>
                            <select name="payment_method" id="PaymnetMethodSelect" class="form-control" required>
                                <option value="">Select Payment Method</option>
                                @foreach($gateways as $gateway)
                                <option value="{{ $gateway->id }}" {{ old('payment_method', $booking->payment_method) == $gateway->id ? 'selected' : '' }}>
                                    {{ $gateway->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price Summary -->
                        <div class="col-md-6 mb-3">
                            <label>Price Summary</label>
                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Original Amount:</span>
                                    <strong id="original-amount">₹{{ number_format($booking->amount, 2) }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>Discount:</span>
                                    <strong id="discount-amount">₹{{ number_format($booking->discount, 2) }}</strong>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <span>Total Payable:</span>
                                    <strong id="final-amount">₹{{ number_format($booking->final_amount, 2) }}</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden Price Fields -->
                        <input type="hidden" name="original_amount" id="original_amount" value="{{ $booking->amount }}">
                        <input type="hidden" name="discount" id="discount" value="{{ $booking->discount }}">
                        <input type="hidden" name="total_amount" id="total_amount" value="{{ $booking->final_amount }}">
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Update Booking</button>
                </form>
            </div>

            <x-app.footer />
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const astrologerSelect = document.getElementById("astrologerSelect");
            const dateSelect = document.getElementById("dateSelect");
            const timeSlotsDiv = document.getElementById("timeSlots");
            const amountInput = document.getElementById("amount");
            const slotsField = document.getElementById("slots");
            const applyCouponBtn = document.getElementById("apply-coupon");
            const couponInput = document.getElementById("coupon_code");
            const couponMsg = document.getElementById("coupon-message");

            const originalAmountEl = document.getElementById("original-amount");
            const discountAmountEl = document.getElementById("discount-amount");
            const finalAmountEl = document.getElementById("final-amount");

            const originalAmountInput = document.getElementById("original_amount");
            const discountInput = document.getElementById("discount");
            const totalAmountInput = document.getElementById("total_amount");

            let ratePerMinute = 0;
            let appliedDiscount = parseFloat("{{ $booking->discount ?? 0 }}");

            // Load initial stored slots
            let selectedSlots = JSON.parse(slotsField.value || '[]');

            function loadAvailableSlots() {
                const astrologerId = astrologerSelect.value;
                const date = dateSelect.value;
                const bookingId = "{{ $booking->id }}";

                if (!astrologerId || !date) return;

                fetch(`{{ url('/bookings/available-slots') }}?astrologer_id=${astrologerId}&date=${date}&booking_id=${bookingId}`)
                    .then(res => res.json())
                    .then(data => {

                        ratePerMinute = parseFloat(data.rate_per_minute || 0);
                        timeSlotsDiv.innerHTML = "";

                        /** Do NOT overwrite selectedSlots — only preload once */
                        const selectedFromDB = data.selected_slots || [];

                        if (selectedSlots.length === 0) {
                            selectedSlots = selectedFromDB.map(s => ({
                                start: s.start,
                                end: s.end
                            }));
                        }

                        data.available_slots.forEach(slot => {
                            const [start, end] = slot.split(" - ");
                            const isSelected = selectedSlots.some(s => s.start === start && s.end === end);

                            const btn = document.createElement("button");
                            btn.type = "button";
                            btn.className = `btn btn-sm ${isSelected ? 'btn-primary' : 'btn-outline-primary'}`;
                            btn.textContent = `${start} - ${end}`;

                            btn.addEventListener("click", function() {
                                toggleSlot(start, end, btn);
                            });

                            timeSlotsDiv.appendChild(btn);
                        });

                        updateSelectedSlots();
                    });
            }

            function toggleSlot(start, end, btn) {
                const index = selectedSlots.findIndex(s => s.start === start && s.end === end);

                if (index !== -1) {
                    // Remove
                    selectedSlots.splice(index, 1);
                    btn.classList.remove("btn-primary");
                    btn.classList.add("btn-outline-primary");
                } else {
                    // Add
                    selectedSlots.push({
                        start,
                        end
                    });
                    btn.classList.remove("btn-outline-primary");
                    btn.classList.add("btn-primary");
                }

                updateSelectedSlots();
            }

            function updateSelectedSlots() {

                // Sort slots by time
                selectedSlots.sort((a, b) => a.start.localeCompare(b.start));

                // Set hidden field
                slotsField.value = JSON.stringify(selectedSlots);

                // Calculate minutes
                const totalMinutes = selectedSlots.reduce((sum, s) => {
                    const [h1, m1] = s.start.split(':').map(Number);
                    const [h2, m2] = s.end.split(':').map(Number);
                    return sum + ((h2 * 60 + m2) - (h1 * 60 + m1));
                }, 0);

                const totalAmount = (totalMinutes * ratePerMinute).toFixed(2);
                amountInput.value = totalAmount;

                const finalAmount = (parseFloat(totalAmount) - appliedDiscount).toFixed(2);

                updatePriceDisplay(parseFloat(totalAmount), appliedDiscount, parseFloat(finalAmount));
            }

            function updatePriceDisplay(original, discount, total) {
                originalAmountEl.textContent = `₹${original.toFixed(2)}`;
                discountAmountEl.textContent = `₹${discount.toFixed(2)}`;
                finalAmountEl.textContent = `₹${total.toFixed(2)}`;

                originalAmountInput.value = original.toFixed(2);
                discountInput.value = discount.toFixed(2);
                totalAmountInput.value = total.toFixed(2);
            }

            function showCouponMessage(msg, success = true) {
                couponMsg.textContent = msg;
                couponMsg.className = success ? "text-success" : "text-danger";
            }

            // Apply coupon
            applyCouponBtn.addEventListener("click", function() {
                const coupon = couponInput.value.trim();
                const originalAmount = parseFloat(amountInput.value) || 0;

                if (!coupon) return showCouponMessage("Please enter a coupon code.", false);
                if (originalAmount <= 0) return showCouponMessage("Select slots before applying coupon.", false);

                fetch("{{ route('coupons.validate') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            coupon_code: coupon,
                            total_amount: originalAmount
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            appliedDiscount = parseFloat(data.discount || 0);
                            const finalTotal = originalAmount - appliedDiscount;
                            updatePriceDisplay(originalAmount, appliedDiscount, finalTotal);
                            showCouponMessage(data.message || "Coupon applied successfully!", true);
                        } else {
                            appliedDiscount = 0;
                            showCouponMessage(data.message || "Invalid coupon.", false);
                            updatePriceDisplay(originalAmount, 0, originalAmount);
                        }
                    });
            });

            astrologerSelect.addEventListener("change", loadAvailableSlots);
            dateSelect.addEventListener("change", loadAvailableSlots);

            // Load initial slots
            loadAvailableSlots();
        });
    </script>
</x-app-layout>