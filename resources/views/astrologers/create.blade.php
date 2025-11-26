<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Astrologers" subtitle="Add New Astrologer" titleUrl="{{ route('astrologers.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4">Add New Astrologer</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('astrologers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- First Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control" placeholder="Enter your first name" value="{{ old('first_name') }}" required>
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" placeholder="Enter your last name" value="{{ old('last_name') }}">
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone_number" class="form-control" placeholder="Enter your phone number" value="{{ old('phone_number') }}" required>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>

                        <!-- Gender -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <!-- Specialization -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Specialization</label>
                            <input type="text" name="specialization" class="form-control" placeholder="Enter your specialization" value="{{ old('specialization') }}">
                        </div>

                        <!-- Experience Years -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Experience (Years)</label>
                            <input type="number" name="experience_years" class="form-control" placeholder="Enter your experience years" value="{{ old('experience_years') }}">
                        </div>

                        <!-- Wallet Balance -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Wallet Balance</label>
                            <input type="number" step="0.01" name="wallet_balance" class="form-control" placeholder="Enter your wallet balance" value="{{ old('wallet_balance', 0.00) }}">
                        </div>

                        <!-- Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount (per minute)</label>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="Enter your per minute charges/amount." value="{{ old('amount', 0.00) }}">
                        </div>

                        <!-- Profile Photo -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Profile Photo</label>
                            <input type="file" name="profile_photo" accept="image/*" class="form-control">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Create Astrologer</button>
                </form>
            </div>

            <x-app.footer />
        </div>
    </main>
</x-app-layout>
