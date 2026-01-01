<x-app-layout>
    <main class="main-content container position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar title="Payment Gateways" />
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Payment Gateways</h4>
            <a href="{{ route('payment_gateways.create') }}" class="btn btn-primary">Add New</a>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gateways as $gateway)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $gateway->name }}</td>
                    <td>{{ $gateway->slug }}</td>
                    <td>{{ ucfirst($gateway->mode) }}</td>
                    <td>
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input status-toggle"
                                data-id="{{ $gateway->id }}"
                                id="statusSwitch{{ $gateway->id }}"
                                {{ $gateway->status ? 'checked' : '' }}>
                            <label class="form-check-label" for="statusSwitch{{ $gateway->id }}">
                                {{ $gateway->status ? 'Active' : 'Inactive' }}
                            </label>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('payment_gateways.edit', $gateway->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('payment_gateways.destroy', $gateway->id) }}" method="POST" style="display:inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $gateways->links() }}
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('.status-toggle').on('change', function() {
                let id = $(this).data('id');
                let isChecked = $(this).is(':checked');
                let label = $(this).siblings('label');

                $.ajax({
                    url: "{{ url('/payment_gateways') }}/" + id + "/toggle-status",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.status) {
                            label.text('Active');
                            toastr.success('Gateway activated successfully', 'Success');
                        } else {
                            label.text('Inactive');
                            toastr.info('Gateway deactivated', 'Info');
                        }
                    },
                    error: function() {
                        toastr.error('Something went wrong! Please try again.', 'Error');
                    }
                });
            });
        });
    </script>
</x-app-layout>