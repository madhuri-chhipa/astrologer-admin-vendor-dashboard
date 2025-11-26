<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Bookings" subtitle="Add New Booking" titleUrl="{{ route('bookings.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Add New Booking</h4>

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <!-- User -->
                        <div class="mb-3">
                            <label>User</label>
                            <select name="user_id" class="form-control" required>
                                <option value="">Select User</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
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
                                @foreach($astrologers as $astrologer)
                                <option value="{{ $astrologer->id }}" {{ old('astrologer_id') == $astrologer->id ? 'selected' : '' }}>
                                    {{ $astrologer->name ?? $astrologer->email }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="mb-3">
                            <label>Date</label>
                            <input type="date" name="date" id="dateSelect" class="form-control" required>
                        </div>

                        <!-- Slots -->
                        <div class="mb-3">
                            <label>Available Time Slots</label>
                            <div id="timeSlots" class="d-flex flex-wrap gap-2"></div>
                        </div>

                        <!-- Hidden slots array -->
                        <input type="hidden" name="slots" id="slots">

                        <!-- Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount</label>
                            <input type="number" id="amount" class="form-control" placeholder="Auto-calculated" readonly>
                        </div>

                        <!-- Coupon Code -->
                        <div class="col-md-6 mb-3">
                            <label>Coupon Code</label>
                            <div class="input-group">
                                <input type="text" id="coupon_code" class="form-control" placeholder="Enter Coupon Code">
                                <button type="button" id="apply-coupon" class="btn btn-primary mb-0">Apply</button>
                            </div>
                            <small id="coupon-message" class="d-block mt-2"></small>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-3">
                            <label>Payment Method</label>
                            <select name="payment_method" id="PaymnetMethodSelect" class="form-control" required>
                                <option value="">Select Payment Method</option>
                                @foreach($gateways as $key => $gateway)
                                <option value="{{ $gateway->id }}" {{ old('gateway_id') == $gateway->id ? 'selected' : '' }}>
                                    {{ $gateway->name ?? $gateway->email }}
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
                                    <strong id="original-amount">₹0.00</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>Discount:</span>
                                    <strong id="discount-amount">₹0.00</strong>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <span>Total Payable:</span>
                                    <strong id="final-amount">₹0.00</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden Price Fields -->
                        <input type="hidden" name="original_amount" id="original_amount" value="0">
                        <input type="hidden" name="discount" id="discount" value="0">
                        <input type="hidden" name="total_amount" id="total_amount" value="0">
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Create Booking</button>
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

            let ratePerMinute = 0;
            let selectedSlots = [];

            // Helper to parse "HH:mm:ss" or "HH:mm"
            function parseLocalTime(date, timeString) {
                if (!timeString) return new Date(date + "T00:00:00");

                // Remove AM/PM and trim spaces
                timeString = timeString.toString().trim().toUpperCase();

                let hours = 0,
                    minutes = 0;

                // Handle 12-hour format (e.g., 09:00 AM, 09:00PM)
                const ampmMatch = timeString.match(/(\d{1,2}):(\d{2})\s*(AM|PM)?/);
                if (ampmMatch) {
                    hours = parseInt(ampmMatch[1]);
                    minutes = parseInt(ampmMatch[2]);
                    const meridian = ampmMatch[3];

                    if (meridian === "PM" && hours < 12) hours += 12;
                    if (meridian === "AM" && hours === 12) hours = 0;
                } else {
                    // Handle 24-hour (HH:mm:ss or HH:mm)
                    const parts = timeString.split(":").map(Number);
                    hours = parts[0] || 0;
                    minutes = parts[1] || 0;
                }

                const d = new Date(date + "T00:00:00");
                d.setHours(hours, minutes, 0, 0);
                return d;
            }

            function formatTime(date) {
                return date.toTimeString().slice(0, 5); // "HH:mm"
            }

            function loadAvailableSlots() {
                const astrologerId = astrologerSelect.value;
                const date = dateSelect.value;
                if (!astrologerId || !date) return;

                fetch(`{{ url('/bookings/available-slots') }}?astrologer_id=${astrologerId}&date=${date}`)
                    .then(res => res.json())
                    .then(data => {
                        ratePerMinute = parseFloat(data.rate_per_minute || 0);
                        selectedSlots = [];
                        updateSelectedSlots();
                        timeSlotsDiv.innerHTML = "";

                        // ✅ Parse working hours properly
                        const startTime = parseLocalTime(date, data.working_hours.start);
                        const endTime = parseLocalTime(date, data.working_hours.end);

                        // ✅ Parse booked slots correctly
                        const booked = data.booked_slots.map(slot => ({
                            start: parseLocalTime(date, slot.start_time),
                            end: parseLocalTime(date, slot.end_time)
                        }));

                        for (let current = new Date(startTime.getTime()); current < endTime; current.setMinutes(current.getMinutes() + 30)) {
                            const next = new Date(current.getTime());
                            next.setMinutes(next.getMinutes() + 30);

                            const isBooked = booked.some(slot =>
                                (current >= slot.start && current < slot.end) ||
                                (next > slot.start && next <= slot.end)
                            );

                            const btn = document.createElement("button");
                            btn.type = "button";
                            btn.className = `btn ${isBooked ? 'btn-secondary' : 'btn-outline-primary'} btn-sm`;
                            btn.textContent = `${formatTime(current)} - ${formatTime(next)}`;
                            btn.disabled = isBooked;

                            if (!isBooked) {
                                const slotStart = new Date(current.getTime());
                                const slotEnd = new Date(next.getTime());
                                const slotKey = `${formatTime(slotStart)}-${formatTime(slotEnd)}`;

                                btn.addEventListener("click", function() {
                                    const existing = selectedSlots.findIndex(s => s.key === slotKey);

                                    if (existing !== -1) {
                                        selectedSlots.splice(existing, 1);
                                        btn.classList.remove("btn-primary");
                                        btn.classList.add("btn-outline-primary");
                                    } else {
                                        selectedSlots.push({
                                            key: slotKey,
                                            start: formatTime(slotStart),
                                            end: formatTime(slotEnd),
                                            minutes: 30
                                        });
                                        btn.classList.remove("btn-outline-primary");
                                        btn.classList.add("btn-primary");
                                    }
                                    updateSelectedSlots();
                                });
                            }
                            timeSlotsDiv.appendChild(btn);
                        }
                    })
                    .catch(() => {
                        timeSlotsDiv.innerHTML = "<p class='text-danger'>Failed to load slots.</p>";
                    });
            }

            function updateSelectedSlots() {
                // ✅ Always sort slots by start time before saving
                selectedSlots.sort((a, b) => a.start.localeCompare(b.start));

                const totalMinutes = selectedSlots.reduce((sum, s) => sum + s.minutes, 0);
                const totalAmount = (totalMinutes * ratePerMinute).toFixed(2);

                slotsField.value = JSON.stringify(selectedSlots.map(s => ({
                    start: s.start,
                    end: s.end
                })));
                amountInput.value = totalAmount;

                updatePriceDisplay(parseFloat(totalAmount), 0, parseFloat(totalAmount));
            }

            astrologerSelect.addEventListener("change", loadAvailableSlots);
            dateSelect.addEventListener("change", loadAvailableSlots);

            // === Coupon Section ===
            const applyCouponBtn = document.getElementById("apply-coupon");
            const couponInput = document.getElementById("coupon_code");
            const couponMsg = document.getElementById("coupon-message");

            const originalAmountEl = document.getElementById("original-amount");
            const discountAmountEl = document.getElementById("discount-amount");
            const finalAmountEl = document.getElementById("final-amount");

            const originalAmountInput = document.getElementById("original_amount");
            const discountInput = document.getElementById("discount");
            const totalAmountInput = document.getElementById("total_amount");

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
                            const discount = parseFloat(data.discount || 0);
                            const finalTotal = parseFloat(data.final_total || (originalAmount - discount));
                            updatePriceDisplay(originalAmount, discount, finalTotal);
                            showCouponMessage(data.message || "Coupon applied successfully!", true);
                        } else {
                            showCouponMessage(data.message || "Invalid coupon.", false);
                            updatePriceDisplay(originalAmount, 0, originalAmount);
                        }
                    })
                    .catch(() => showCouponMessage("Error applying coupon.", false));
            });

            function showCouponMessage(msg, success = true) {
                couponMsg.textContent = msg;
                couponMsg.className = success ? "text-success" : "text-danger";
            }

            function updatePriceDisplay(original, discount, total) {
                originalAmountEl.textContent = `₹${original.toFixed(2)}`;
                discountAmountEl.textContent = `₹${discount.toFixed(2)}`;
                finalAmountEl.textContent = `₹${total.toFixed(2)}`;
                originalAmountInput.value = original.toFixed(2);
                discountInput.value = discount.toFixed(2);
                totalAmountInput.value = total.toFixed(2);
            }
        });
    </script>
</x-app-layout>