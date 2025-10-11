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
                        <div class="mb-3">
                            <label>User</label>
                            <select name="user_id" class="form-control" required>
                                <option value="">Select User</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name ?? $user->email }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Astrologer</label>
                            <select name="astrologer_id" id="astrologerSelect" class="form-control" required>
                                <option value="">Select Astrologer</option>
                                @foreach($astrologers as $astrologer)
                                <option value="{{ $astrologer->id }}" {{ old('astrologer_id') == $astrologer->id ? 'selected' : '' }}>{{ $astrologer->name ?? $astrologer->email }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Date</label>
                            <input type="date" name="date" id="dateSelect" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Available Time Slots</label>
                            <div id="timeSlots" class="d-flex flex-wrap gap-2"></div>
                        </div>

                        <input type="hidden" name="start_time" id="start_time">
                        <input type="hidden" name="end_time" id="end_time">

                        <!-- Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount</label>
                            <input type="number" name="amount" placeholder="Enter amount" class="form-control" value="{{ old('amount') }}" step="0.01" required>
                        </div>

                        <!-- Discount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount</label>
                            <input type="number" name="discount" placeholder="Enter discount" class="form-control" value="{{ old('discount') }}" step="0.01" value="0">
                        </div>

                        <!-- Final Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Final Amount</label>
                            <input type="number" name="final_amount" placeholder="Enter final amount" class="form-control" value="{{ old('final_amount') }}" step="0.01" required>
                        </div>

                        <!-- Payment Status -->
                        <!-- <div class="col-md-6 mb-3">
                            <label class="form-label">Payment Status</label>
                            <select name="payment_status" class="form-select">
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="failed">Failed</option>
                                <option value="refunded">Refunded</option>
                            </select>
                        </div> -->

                        <!-- Booking Status -->
                        <!-- <div class="col-md-6 mb-3">
                            <label class="form-label">Booking Status</label>
                            <select name="booking_status" class="form-select">
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="rescheduled">Rescheduled</option>
                                <option value="no_show">No Show</option>
                            </select>
                        </div> -->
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

            // ✅ 1️⃣ Add this helper function near the top
            function parseLocalTime(date, timeString) {
                // Handles both "HH:MM" and "HH:MM:SS"
                const [hours, minutes, seconds] = timeString.split(':').map(Number);
                const d = new Date(date);
                d.setHours(hours, minutes, seconds || 0, 0);
                return d;
            }

            function loadAvailableSlots() {
                const astrologerId = astrologerSelect.value;
                const date = dateSelect.value;
                if (!astrologerId || !date) return;

                fetch(`{{ url('/bookings/available-slots') }}?astrologer_id=${astrologerId}&date=${date}`)
                    .then(res => res.json())
                    .then(data => {
                        timeSlotsDiv.innerHTML = '';

                        const startTime = parseLocalTime(date, data.working_hours.start);
                        const endTime = parseLocalTime(date, data.working_hours.end);

                        // ✅ 2️⃣ REPLACE your old booked[] mapping with this:
                        const booked = data.booked_slots.map(slot => ({
                            start: parseLocalTime(date, slot.start_time),
                            end: parseLocalTime(date, slot.end_time)
                        }));

                        // ✅ 3️⃣ Keep the rest of your slot-generation logic as is:
                        for (let current = new Date(startTime); current < endTime; current.setMinutes(current.getMinutes() + 30)) {
                            const t = new Date(current.getTime());
                            const next = new Date(current.getTime());
                            next.setMinutes(next.getMinutes() + 30);

                            const isBooked = booked.some(slot =>
                                (t >= slot.start && t < slot.end) ||
                                (next > slot.start && next <= slot.end) ||
                                (t <= slot.start && next >= slot.end)
                            );

                            const btn = document.createElement("button");
                            btn.type = "button";
                            btn.className = `btn ${isBooked ? 'btn-secondary' : 'btn-outline-primary'} btn-sm`;
                            btn.textContent = `${t.toTimeString().slice(0,5)} - ${next.toTimeString().slice(0,5)}`;
                            btn.disabled = isBooked;

                            if (!isBooked) {
                                btn.addEventListener("click", function() {
                                    document.querySelectorAll("#timeSlots button").forEach(b => b.classList.remove("active"));
                                    btn.classList.add("active");
                                    document.getElementById("start_time").value = t.toTimeString().slice(0, 5);
                                    document.getElementById("end_time").value = next.toTimeString().slice(0, 5);
                                });
                            }

                            timeSlotsDiv.appendChild(btn);
                        }
                    })
                    .catch(err => console.error(err));
            }

            astrologerSelect.addEventListener("change", loadAvailableSlots);
            dateSelect.addEventListener("change", loadAvailableSlots);
        });
    </script>
</x-app-layout>