<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar title="CartItems" />
        <div class="container-fluid py-4 px-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div class="d-sm-flex align-items-center">
                                <div>
                                    <h6 class="font-weight-semibold text-lg mb-0">Cart Items list</h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 py-0">
                            <div class="border-bottom py-3 px-3 d-sm-flex align-items-center gap-2">
                                <div class="input-group w-sm-25">
                                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    <input type="text" id="filter-user" class="form-control"
                                        placeholder="User name / email / mobile">
                                </div>

                                <div class="input-group w-sm-25">
                                    <span class="input-group-text"><i class="fa fa-box"></i></span>
                                    <input type="text" id="filter-product" class="form-control"
                                        placeholder="Product name / SKU / slug">
                                </div>

                                <div class="input-group w-sm-20">
                                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                    <input type="date" id="filter-from-date" class="form-control">
                                </div>

                                <div class="input-group w-sm-20">
                                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                    <input type="date" id="filter-to-date" class="form-control">
                                </div>
                            </div>

                            <div class="table-responsive p-0">
                                <table id="cartitems-table" class="table table-striped table-hover align-middle w-100">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="text-start px-2">S.No</th>
                                            <th class="text-start px-2">User</th>
                                            <th class="text-start px-2">Product</th>
                                            <th class="text-start px-2">Qty</th>
                                            <th class="text-start px-2">Price</th>
                                            <th class="text-start px-2">Total</th>
                                            <th class="text-start px-2">Created</th>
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
        $(document).ready(function() {
            const table = $('#cartitems-table').DataTable({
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
                    url: "{{ route('cartitems.data') }}",
                    data: function (d) {
                        d.user      = $('#filter-user').val();
                        d.product   = $('#filter-product').val();
                        d.from_date = $('#filter-from-date').val();
                        d.to_date   = $('#filter-to-date').val();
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
                        data: 'user_info',
                        name: 'user_info'
                    },
                    {
                        data: 'product_info',
                        name: 'product_info'
                    },
                    {
                        data: 'quantity',
                        name: 'quantity',
                    },
                    {
                        data: 'price',
                        name: 'price'
                    },
                    {
                        data: 'total',
                        name: 'total'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        className: 'text-center',
                        width: '120px'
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
            $('#filter-user, #filter-product, #filter-from-date, #filter-to-date').on('keyup change', function() {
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
