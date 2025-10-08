<x-app-layout>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar title="Users" />
        <div class="container-fluid py-4 px-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div class="d-sm-flex align-items-center">
                                <div>
                                    <h6 class="font-weight-semibold text-lg mb-0">Customers list</h6>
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
                                        <span class="btn-inner--text">Add member</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 py-0">
                            <div class="border-bottom py-3 px-3 d-sm-flex align-items-center gap-2">
                                <div class="input-group w-sm-25 me-2">
                                    <span class="input-group-text text-body"><i class="fa fa-user"></i></span>
                                    <input type="text" id="filter-name" class="form-control"
                                        placeholder="Filter by Name">
                                </div>
                                <div class="input-group w-sm-25 me-2">
                                    <span class="input-group-text text-body"><i class="fa fa-phone"></i></span>
                                    <input type="text" id="filter-phone" class="form-control"
                                        placeholder="Filter by Phone">
                                </div>
                                <div class="input-group w-sm-25 ms-auto">
                                    <span class="input-group-text text-body"><i class="fa fa-envelope"></i></span>
                                    <input type="text" id="filter-email" class="form-control"
                                        placeholder="Filter by Email">
                                </div>
                            </div>

                            <div class="table-responsive p-0">
                                <table id="users-table" class="table table-striped table-hover align-middle w-100">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th>S.No</th>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Created</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <x-app.footer />
        </div>
    </main>
    <script>
        $(document).ready(function() {
            const table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                lengthChange: false,
                pageLength: 10,
                order: [
                    [4, 'desc']
                ],
                dom: 't<"row mt-3 p-3"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6 d-flex justify-content-end"p>>',

                ajax: {
                    url: "{{ route('users.data') }}",
                    data: function(d) {
                        d.name = $('#filter-name').val();
                        d.phone = $('#filter-phone').val();
                        d.email = $('#filter-email').val();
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
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'mobile_number',
                        name: 'mobile_number',
                        title: 'Phone'
                    },
                    {
                        data: 'email',
                        name: 'email'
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
                        className: 'text-end',
                        width: '70px'
                    }
                ]
            });
            $('#filter-name, #filter-phone, #filter-email').on('keyup change', function() {
                table.draw();
            });
        });
    </script>
</x-app-layout>
