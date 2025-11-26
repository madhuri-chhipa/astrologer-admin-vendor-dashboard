<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-app.navbar title="Orders" subtitle="Add New Order" titleUrl="{{ route('orders.index') }}" />

        <div class="container-fluid py-4 px-5">
            <div class="card shadow-lg p-4 rounded-3">
                <h4 class="mb-4"> Add Payment Gateway</h4>
                <form action="{{ route('payment_gateways.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                    </div>

                    <div class="mb-3">
                        <label>Slug</label>
                        <input type="text" name="slug" class="form-control" required value="{{ old('slug') }}">
                    </div>

                    <div class="mb-3">
                        <label>Provider</label>
                        <input type="text" name="provider" class="form-control" value="{{ old('provider') }}">
                    </div>

                    <div class="mb-3">
                        <label>Mode</label>
                        <select name="mode" class="form-control">
                            <option value="sandbox">Sandbox</option>
                            <option value="live">Live</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Credentials (JSON)</label>
                        <textarea name="credentials" class="form-control" placeholder='{"api_key": "xxx", "secret": "yyy"}'></textarea>
                    </div>

                    <button class="btn btn-primary">Save</button>
                </form>
            </div>
            <x-app.footer />
        </div>
    </main>
</x-app-layout>