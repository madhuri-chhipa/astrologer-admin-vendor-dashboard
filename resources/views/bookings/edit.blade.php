<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Bookings" subtitle="Edit New Booking" titleUrl="{{ route('bookings.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Edit Booking</h4>
                <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <!-- User -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">User</label>
                            <select name="user_id" class="form-select" required>
                                <option value="">Select User</option>
                                @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $booking->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name ?? $user->email }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Astrologer -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Astrologer</label>
                            <select name="astrologer_id" class="form-select" required>
                                <option value="">Select Astrologer</option>
                                @foreach ($astrologers as $astro)
                                <option value="{{ $astro->id }}" {{ old('astrologer_id', $booking->astrologer_id) == $astro->id ? 'selected' : '' }}>{{ $astro->name ?? $astro->email }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control" value="{{ old('date', $booking->date) }}" required>
                        </div>

                        <!-- Start Time -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $booking->start_time) }}" required>
                        </div>

                        <!-- End Time -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Time</label>
                            <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $booking->end_time) }}" required>
                        </div>

                        <!-- Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount</label>
                            <input type="number" name="amount" class="form-control" placeholder="Enter amount" value="{{ old('amount', $booking->amount) }}" step="0.01" required>
                        </div>

                        <!-- Discount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount</label>
                            <input type="number" name="discount" class="form-control" placeholder="Enter discount" value="{{ old('discount', $booking->discount) }}" step="0.01" value="0">
                        </div>

                        <!-- Final Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Final Amount</label>
                            <input type="number" name="final_amount" class="form-control" placeholder="Enter final amount" value="{{ old('final_amount', $booking->final_amount) }}" step="0.01" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Edit Booking</button>
                </form>
            </div>
            <x-app.footer />
        </div>
    </main>
</x-app-layout>