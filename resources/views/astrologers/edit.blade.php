<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Astrologers" subtitle="Edit Astrologer" titleUrl="{{ route('astrologers.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Edit Astrologer</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('astrologers.update', $astrologer->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- First Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control"
                                   value="{{ old('first_name', $astrologer->first_name) }}" placeholder="Enter your first name" required>
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control"
                                   value="{{ old('last_name', $astrologer->last_name) }}"
                                   placeholder="Enter your last name">
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $astrologer->email) }}" placeholder="Enter your email" required>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone_number" class="form-control"
                                   value="{{ old('phone_number', $astrologer->phone_number) }}" placeholder="Enter your phone number" required>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password (Leave blank if not changing)</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password">
                        </div>

                        <!-- Gender -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', $astrologer->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $astrologer->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', $astrologer->gender) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <!-- Specialization -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Specialization</label>
                            <input type="text" name="specialization" class="form-control"
                                   value="{{ old('specialization', $astrologer->specialization) }}" placeholder="Enter your specialization">
                        </div>

                        <!-- Experience Years -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Experience (Years)</label>
                            <input type="number" name="experience_years" class="form-control"
                                   value="{{ old('experience_years', $astrologer->experience_years) }}" placeholder="Enter your experience years">
                        </div>

                        <!-- Wallet Balance -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Wallet Balance</label>
                            <input type="number" step="0.01" name="wallet_balance" class="form-control"
                                   value="{{ old('wallet_balance', $astrologer->wallet_balance) }}" placeholder="Enter your wallet balance">
                        </div>

                        <!-- Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount (per minute)</label>
                            <input type="number" step="0.01" name="amount" placeholder="Enter your per minute charges/amount." class="form-control"
                                   value="{{ old('amount', $astrologer->amount) }}">
                        </div>

                        <!-- Profile Photo -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Profile Photo</label>
                            <input type="file" name="profile_photo" accept="image/*" class="form-control">

                            @if ($astrologer->profile_photo)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $astrologer->profile_photo) }}" width="100" class="rounded">
                                </div>
                            @endif
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success mt-3">Update Astrologer</button>
                </form>
            </div>

            <x-app.footer />
        </div>
    </main>
</x-app-layout>
