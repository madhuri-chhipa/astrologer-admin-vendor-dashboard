<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Orders" subtitle="Add New Order" titleUrl="{{ route('orders.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4>Edit Payment Gateway</h4>
                <form action="{{ route('payment_gateways.update', $gateway->id) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $gateway->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug', $gateway->slug) }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Provider</label>
                        <input type="text" name="provider" class="form-control" value="{{ old('provider', $gateway->provider) }}">
                    </div>

                    <div class="mb-3">
                        <label>Mode</label>
                        <select name="mode" class="form-control">
                            <option value="sandbox" {{ $gateway->mode == 'sandbox' ? 'selected' : '' }}>Sandbox</option>
                            <option value="live" {{ $gateway->mode == 'live' ? 'selected' : '' }}>Live</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Credentials (JSON)</label>
                        <textarea name="credentials" class="form-control">{{ json_encode($gateway->credentials, JSON_PRETTY_PRINT) }}</textarea>
                    </div>
                    <button class="btn btn-primary">Update</button>
                </form>
            </div>
            <x-app.footer />
        </div>
    </main>
</x-app-layout>
