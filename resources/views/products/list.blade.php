<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar title="Products" />
        <div class="container-fluid py-4 px-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div class="d-sm-flex align-items-center">
                                <div>
                                    <h6 class="font-weight-semibold text-lg mb-0">Products list</h6>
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
                                        <a href="{{ route('products.create') }}">
                                            <span class="btn-inner--text text-white">Add product</span>
                                        </a>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 py-0">
                            <div class="border-bottom py-3 px-3 d-sm-flex align-items-center gap-2">
                                <div class="input-group w-sm-25">
                                    <span class="input-group-text">
                                        <i class="fa fa-box"></i>
                                    </span>
                                    <input type="text" id="filter-name" class="form-control" placeholder="Product Name">
                                </div>

                                {{-- SKU --}}
                                <div class="input-group w-sm-25">
                                    <span class="input-group-text">
                                        <i class="fa fa-barcode"></i>
                                    </span>
                                    <input type="text" id="filter-sku" class="form-control" placeholder="SKU">
                                </div>

                                {{-- Category --}}
                                <div class="input-group w-sm-25">
                                    <span class="input-group-text">
                                        <i class="fa fa-list"></i>
                                    </span>
                                    <select id="filter-category" class="form-control">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $c)
                                            <option value="{{ $c->id }}">{{ $c->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Featured --}}
                                <div class="input-group w-sm-20">
                                    <span class="input-group-text">
                                        <i class="fa fa-star"></i>
                                    </span>
                                    <select id="filter-featured" class="form-control">
                                        <option value="">Featured?</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>

                                {{-- Trending --}}
                                <div class="input-group w-sm-20">
                                    <span class="input-group-text">
                                        <i class="fa fa-fire"></i>
                                    </span>
                                    <select id="filter-trending" class="form-control">
                                        <option value="">Trending?</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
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
                                <table id="products-table" class="table table-striped table-hover align-middle w-100">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="text-start px-2">S.No</th>
                                            <th class="text-start px-2">Image</th>
                                            <th class="text-start px-2">Name</th>
                                            <th class="text-start px-2">SKU</th>
                                            <th class="text-start px-2">Category</th>
                                            <th class="text-start px-2">Price</th>
                                            <th class="text-start px-2">Qty</th>
                                            <th class="text-start px-2">Featured</th>
                                            <th class="text-start px-2">Trending</th>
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
        $(document).on('click', '.delete-product', function () {
            let id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "This product will be moved to trash!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/products/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (res) {
                            Swal.fire(
                                'Deleted!',
                                res.message ?? 'Product deleted successfully',
                                'success'
                            );

                            $('#products-table').DataTable().draw(false);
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
            let productId = $(this).data('id');
            let status = $(this).prop('checked') ? 1 : 0;

            $.ajax({
                url: '/products/' + productId + '/status',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    status: status
                },
               success: function (res) {
                    toastr.success(
                        status ? 'Products activated successfully' : 'Products deactivated successfully'
                    );
                },
                error: function () {
                    toastr.error('Something went wrong');
                }
            });
        });
        $(document).ready(function() {
            const table = $('#products-table').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                lengthChange: false,
                pageLength: 5,
                order: [
                    [10, 'desc']
                ],
                dom: 't<"d-none"p>',

                ajax: {
                    url: "{{ route('products.data') }}",
                    data: function (d) {
                        d.name   = $('#filter-name').val();
                        d.sku    = $('#filter-sku').val();
                        d.category_id = $('#filter-category').val();
                        d.is_featured = $('#filter-featured').val();
                        d.is_trending = $('#filter-trending').val();
                        d.status = $('#filter-status').val();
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
                        data: 'product_image',
                        name: 'product_image',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'sku',
                        name: 'sku',
                    },
                    {
                        data: 'category',
                        name: 'category',
                        orderable:false,
                    },
                    {
                        data: 'price',
                        name: 'price',
                        orderable:false,
                    },
                    {
                        data: 'quantity',
                        name: 'quantity'
                    },
                    {
                        data: 'is_featured',
                        name: 'is_featured',
                        orderable:false,
                    },
                    {
                        data: 'is_trending',
                        name: 'is_trending',
                        orderable:false,
                    },
                    {
                        data: 'status',
                        name: 'status',
                        className: 'text-center',
                        width: '70px'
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
            $('#filter-name, #filter-sku, #filter-category, #filter-featured, #filter-trending, #filter-status, #filter-from-date, #filter-to-date').on('keyup change', function() {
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
