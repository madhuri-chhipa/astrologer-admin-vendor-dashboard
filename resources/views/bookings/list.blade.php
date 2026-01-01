<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar title="Bookings" />
        <div class="container-fluid py-4 px-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div class="d-sm-flex align-items-center">
                                <div>
                                    <h6 class="font-weight-semibold text-lg mb-0">Bookings list</h6>
                                </div>
                                <div class="ms-auto d-flex">
                                    <button type="button"
                                        class="btn btn-sm btn-dark btn-icon d-flex align-items-center me-2">
                                        <span class="btn-inner--icon">
                                            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" fill="currentColor" class="d-block me-2">
                                                <path
                                                    d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z" />
                                            </svg>
                                        </span>
                                        <a href="{{ route('bookings.create') }}">
                                            <span class="btn-inner--text text-white">Add booking</span>
                                        </a>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 py-0">
                            <div class="border-bottom py-3 px-3 d-sm-flex align-items-center gap-2">
                                <div class="input-group w-sm-25">
                                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    <input type="text" id="filter-customer" class="form-control"
                                        placeholder="Customer name / email">
                                </div>

                                <div class="input-group w-sm-25">
                                    <span class="input-group-text"><i class="fa fa-star"></i></span>
                                    <input type="text" id="filter-astrologer" class="form-control"
                                        placeholder="Astrologer">
                                </div>

                                <div class="input-group w-sm-20">
                                    <span class="input-group-text"><i class="fa fa-credit-card"></i></span>
                                    <select id="filter-payment-status" class="form-control">
                                        <option value="">Payment Status</option>
                                        <option value="paid">Paid</option>
                                        <option value="pending">Pending</option>
                                        <option value="failed">Failed</option>
                                    </select>
                                </div>

                                <div class="input-group w-sm-20">
                                    <span class="input-group-text"><i class="fa fa-info-circle"></i></span>
                                    <select id="filter-booking-status" class="form-control">
                                        <option value="">Booking Status</option>
                                        <option value="confirmed">Confirmed</option>
                                        <option value="pending">Pending</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                                 <div class="input-group w-sm-25 me-2">
                                    <span class="input-group-text text-body">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                    <input type="date" id="filter-from-date" class="form-control">
                                </div>

                                <div class="input-group w-sm-25 me-2">
                                    <span class="input-group-text text-body">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                    <input type="date" id="filter-to-date" class="form-control">
                                </div>
                            </div>

                            <div class="table-responsive p-0">
                                <table id="bookings-table" class="table table-striped table-hover align-middle w-100">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="text-start px-2">S.No</th>
                                            <th class="text-start px-2">Customer</th>
                                            <th class="text-start px-2">Astrologer</th>
                                            <th class="text-start px-2">Date</th>
                                            <th class="text-start px-2">Slots</th>
                                            <th class="text-start px-2">Duration</th>
                                            <th class="text-start px-2">Amount</th>
                                            <th class="text-start px-2">Payment</th>
                                            <th class="text-start px-2">Status</th>
                                            <th class="text-start px-2">Created</th>
                                            <th class="text-start px-2" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                                <div class="border-top py-3 px-3 d-flex align-items-center">
                                    <button id="btn-prev" class="btn btn-sm btn-white d-sm-block d-none mb-0">Previous</button>
                                    <nav aria-label="..." class="ms-auto">
                                        <ul id="custom-pagination" class="pagination pagination-light mb-0">
                                           
                                        </ul>
                                    </nav>
                                    <button id="btn-next" class="btn btn-sm btn-white d-sm-block d-none mb-0 ms-auto">Next</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <x-app.footer />
        </div>
    </main>
    <script>
        $(document).on('click', '.delete-booking', function () {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "This booking will be moved to trash!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/bookings/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (res) {
                            Swal.fire(
                                'Deleted!',
                                res.message ?? 'Booking deleted successfully',
                                'success'
                            );

                            $('#bookings-table').DataTable().draw(false);
                        },
                        error: function () {
                            Swal.fire(
                                'Error!',
                                'Something went wrong while deleting',
                                'error'
                            );
                        }
                    });
                }
            });
        });
        $(document).on('change', '.status-toggle', function () {
            let bookingId = $(this).data('id');
            let status = $(this).prop('checked') ? 1 : 0;

            $.ajax({
                url: '/bookings/' + bookingId + '/status',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    status: status
                },
               success: function (res) {
                    toastr.success(
                        status ? 'Bookings activated successfully' : 'Bookings deactivated successfully'
                    );
                },
                error: function () {
                    toastr.error('Something went wrong');
                }
            });
        });
        $(document).ready(function() {
            const table = $('#bookings-table').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                lengthChange: false,
                pageLength: 5,
                order: [
                    [6, 'desc']
                ],
                dom: 't<"d-none"p>',

                ajax: {
                    url: "{{ route('bookings.data') }}",
                    data: function (d) {
                        d.customer        = $('#filter-customer').val();
                        d.astrologer      = $('#filter-astrologer').val();
                        d.payment_status  = $('#filter-payment-status').val();
                        d.booking_status  = $('#filter-booking-status').val();
                        d.from_date    = $('#filter-from-date').val();
                        d.to_date      = $('#filter-to-date').val();
                    }
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        width: '60px'
                    },
                    {
                        data: 'customer',
                        name: 'customer'
                    },
                    {
                        data: 'astrologer',
                        name: 'astrologer'
                    },
                    {
                        data: 'date',
                        name: 'date',
                    },
                    {
                        data: 'slots',
                        name: 'slots'
                    },
                    {
                        data: 'duration_minutes',
                        name: 'duration_minutes'
                    },
                    {
                        data: 'final_amount',
                        name: 'final_amount'
                    },
                    {
                        data: 'payment_status',
                        name: 'payment_status',
                    },
                    {
                        data: 'booking_status',
                        name: 'booking_status',
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        className: 'text-center',
                        width: '120px'
                    },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        width: '70px'
                    }
                ],
                drawCallback: function () {
                    $('.status-toggle').bootstrapToggle('destroy').bootstrapToggle({
                        size: 'small'
                    });
                    buildPagination(this.api());
                }
            });
            let filterTimer;
            $('#filter-customer, #filter-astrologer, #filter-payment-status, #filter-booking-status, #filter-from-date, #filter-to-date').on('keyup change', function() {
                clearTimeout(filterTimer);
                filterTimer = setTimeout(() => {
                    table.draw();
                }, 400);
            });
            $(document).on('click', '#custom-pagination a', function () {
                const page = $(this).data('page');
                table.page(page).draw(false);
            });
    
            $('#btn-prev').on('click', function () {
                table.page('previous').draw(false);
            });
    
            $('#btn-next').on('click', function () {
                table.page('next').draw(false);
            });
        });
        function buildPagination(api) {
            const info = api.page.info();
            const totalPages = info.pages;
            const currentPage = info.page + 1;

            let html = '';

            for (let i = 1; i <= totalPages; i++) {
                if (
                    i === 1 ||
                    i === totalPages ||
                    Math.abs(i - currentPage) <= 1
                ) {
                    html += `
                        <li class="page-item ${i === currentPage ? 'active' : ''}">
                            <a class="page-link border-0 font-weight-bold"
                            href="javascript:void(0)"
                            data-page="${i - 1}">
                                ${i}
                            </a>
                        </li>
                    `;
                } else if (
                    i === currentPage - 2 ||
                    i === currentPage + 2
                ) {
                    html += `
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    `;
                }
            }

            $('#custom-pagination').html(html);

            $('#btn-prev').prop('disabled', info.page === 0);
            $('#btn-next').prop('disabled', currentPage === totalPages);
        }
    </script>
</x-app-layout>
