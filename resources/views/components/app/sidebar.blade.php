<style>
    .navbar-vertical .navbar-nav .nav-link[data-bs-toggle="collapse"]::after {
        display: none !important;
        margin-left: 0 !important;
        content: none !important;
    }
</style>
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 bg-slate-900 fixed-start" id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand d-flex align-items-center m-0 p-4" href="#" target="_blank">
            <span class="font-weight-bold text-lg">Finsova Fintech Pvt Ltd</span>
        </a>
    </div>

    <div class="collapse navbar-collapse px-4 w-auto h-100" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ is_current_route('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg width="30px" height="30px" viewBox="0 0 48 48" version="1.1"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <title>dashboard</title>
                            <g id="dashboard" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <g id="template" transform="translate(12.000000, 12.000000)" fill="#FFFFFF"
                                    fill-rule="nonzero">
                                    <path class="color-foreground"
                                        d="M0,1.71428571 C0,0.76752 0.76752,0 1.71428571,0 L22.2857143,0 C23.2325143,0 24,0.76752 24,1.71428571 L24,5.14285714 C24,6.08962286 23.2325143,6.85714286 22.2857143,6.85714286 L1.71428571,6.85714286 C0.76752,6.85714286 0,6.08962286 0,5.14285714 L0,1.71428571 Z"
                                        id="Path"></path>
                                    <path class="color-background"
                                        d="M0,12 C0,11.0532171 0.76752,10.2857143 1.71428571,10.2857143 L12,10.2857143 C12.9468,10.2857143 13.7142857,11.0532171 13.7142857,12 L13.7142857,22.2857143 C13.7142857,23.2325143 12.9468,24 12,24 L1.71428571,24 C0.76752,24 0,23.2325143 0,22.2857143 L0,12 Z"
                                        id="Path"></path>
                                    <path class="color-background"
                                        d="M18.8571429,10.2857143 C17.9103429,10.2857143 17.1428571,11.0532171 17.1428571,12 L17.1428571,22.2857143 C17.1428571,23.2325143 17.9103429,24 18.8571429,24 L22.2857143,24 C23.2325143,24 24,23.2325143 24,22.2857143 L24,12 C24,11.0532171 23.2325143,10.2857143 22.2857143,10.2857143 L18.8571429,10.2857143 Z"
                                        id="Path"></path>
                                </g>
                            </g>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            <!-- Astrologers -->
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between {{ is_current_route(['astrologers.create','astrologers.list']) ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#collapseAstrologers" role="button" aria-expanded="false" aria-controls="collapseAstrologers">
                    <div class="d-flex align-items-center flex-grow-0">
                        <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                            <svg width="30px" height="30px" viewBox="0 0 48 48" version="1.1"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <title>Users</title>
                                <g id="table" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g id="view-grid" transform="translate(12.000000, 12.000000)" fill="#FFFFFF"
                                        fill-rule="nonzero">
                                        <path class="color-foreground"
                                            d="M3.42857143,0 C1.53502286,0 0,1.53502286 0,3.42857143 L0,6.85714286 C0,8.75069143 1.53502286,10.2857143 3.42857143,10.2857143 L6.85714286,10.2857143 C8.75069143,10.2857143 10.2857143,8.75069143 10.2857143,6.85714286 L10.2857143,3.42857143 C10.2857143,1.53502286 8.75069143,0 6.85714286,0 L3.42857143,0 Z"
                                            id="Path"></path>
                                        <path class="color-background"
                                            d="M3.42857143,13.7142857 C1.53502286,13.7142857 0,15.2492571 0,17.1428571 L0,20.5714286 C0,22.4650286 1.53502286,24 3.42857143,24 L6.85714286,24 C8.75069143,24 10.2857143,22.4650286 10.2857143,20.5714286 L10.2857143,17.1428571 C10.2857143,15.2492571 8.75069143,13.7142857 6.85714286,13.7142857 L3.42857143,13.7142857 Z"
                                            id="Path"></path>
                                        <path class="color-background"
                                            d="M13.7142857,3.42857143 C13.7142857,1.53502286 15.2492571,0 17.1428571,0 L20.5714286,0 C22.4650286,0 24,1.53502286 24,3.42857143 L24,6.85714286 C24,8.75069143 22.4650286,10.2857143 20.5714286,10.2857143 L17.1428571,10.2857143 C15.2492571,10.2857143 13.7142857,8.75069143 13.7142857,6.85714286 L13.7142857,3.42857143 Z"
                                            id="Path"></path>
                                        <path class="color-foreground"
                                            d="M13.7142857,17.1428571 C13.7142857,15.2492571 15.2492571,13.7142857 17.1428571,13.7142857 L20.5714286,13.7142857 C22.4650286,13.7142857 24,15.2492571 24,17.1428571 L24,20.5714286 C24,22.4650286 22.4650286,24 20.5714286,24 L17.1428571,24 C15.2492571,24 13.7142857,22.4650286 13.7142857,20.5714286 L13.7142857,17.1428571 Z"
                                            id="Path"></path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <span class="nav-link-text ms-1">Astrologers</span>
                    </div>
                    <i class="fas fa-chevron-down small ms-auto"></i>
                </a>
                <div class="collapse {{ is_current_route(['astrologers.create','astrologers.list']) ? 'show' : '' }}" id="collapseAstrologers">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('astrologers.create') ? 'active bg-secondary' : '' }}" href="{{ route('astrologers.create') }}">
                                Add Astrologer
                            </a>
                        </li>
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('astrologers.list') ? 'active bg-secondary' : '' }}" href="{{ route('astrologers.list') }}">
                                List Astrologers
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Users -->
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ is_current_route(['users.create','users.list']) ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#collapseUsers" role="button" aria-expanded="false" aria-controls="collapseUsers">
                    <div class="d-flex align-items-center flex-grow-0">
                        <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                            <svg width="30px" height="30px" viewBox="0 0 48 48" version="1.1"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <title>Users</title>
                                <g id="table" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g id="view-grid" transform="translate(12.000000, 12.000000)" fill="#FFFFFF"
                                        fill-rule="nonzero">
                                        <path class="color-foreground"
                                            d="M3.42857143,0 C1.53502286,0 0,1.53502286 0,3.42857143 L0,6.85714286 C0,8.75069143 1.53502286,10.2857143 3.42857143,10.2857143 L6.85714286,10.2857143 C8.75069143,10.2857143 10.2857143,8.75069143 10.2857143,6.85714286 L10.2857143,3.42857143 C10.2857143,1.53502286 8.75069143,0 6.85714286,0 L3.42857143,0 Z"
                                            id="Path"></path>
                                        <path class="color-background"
                                            d="M3.42857143,13.7142857 C1.53502286,13.7142857 0,15.2492571 0,17.1428571 L0,20.5714286 C0,22.4650286 1.53502286,24 3.42857143,24 L6.85714286,24 C8.75069143,24 10.2857143,22.4650286 10.2857143,20.5714286 L10.2857143,17.1428571 C10.2857143,15.2492571 8.75069143,13.7142857 6.85714286,13.7142857 L3.42857143,13.7142857 Z"
                                            id="Path"></path>
                                        <path class="color-background"
                                            d="M13.7142857,3.42857143 C13.7142857,1.53502286 15.2492571,0 17.1428571,0 L20.5714286,0 C22.4650286,0 24,1.53502286 24,3.42857143 L24,6.85714286 C24,8.75069143 22.4650286,10.2857143 20.5714286,10.2857143 L17.1428571,10.2857143 C15.2492571,10.2857143 13.7142857,8.75069143 13.7142857,6.85714286 L13.7142857,3.42857143 Z"
                                            id="Path"></path>
                                        <path class="color-foreground"
                                            d="M13.7142857,17.1428571 C13.7142857,15.2492571 15.2492571,13.7142857 17.1428571,13.7142857 L20.5714286,13.7142857 C22.4650286,13.7142857 24,15.2492571 24,17.1428571 L24,20.5714286 C24,22.4650286 22.4650286,24 20.5714286,24 L17.1428571,24 C15.2492571,24 13.7142857,22.4650286 13.7142857,20.5714286 L13.7142857,17.1428571 Z"
                                            id="Path"></path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <span class="nav-link-text ms-1">Users</span>
                    </div>
                    <i class="fas fa-chevron-down small ms-auto"></i>
                </a>
                <div class="collapse {{ is_current_route(['users.create','users.list']) ? 'show' : '' }}" id="collapseUsers">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('users.create') ? 'active bg-secondary' : '' }}" href="{{ route('users.create') }}">
                                Add User
                            </a>
                        </li>
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('users.list') ? 'active bg-secondary' : '' }}" href="{{ route('users.list') }}">
                                List Users
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- Categories -->
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ is_current_route(['categories.create','categories.list']) ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#collapseCategories" role="button" aria-expanded="false" aria-controls="collapseCategories">
                    <div class="d-flex align-items-center flex-grow-0">
                        <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                            <i class="fas fa-tags fa-lg"></i> <!-- Or SVG icon like in Users -->
                        </div>
                        <span class="nav-link-text ms-1">Categories</span>
                    </div>
                    <i class="fas fa-chevron-down small ms-auto"></i>
                </a>
                <div class="collapse {{ is_current_route(['categories.create','categories.list']) ? 'show' : '' }}" id="collapseCategories">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('categories.create') ? 'active bg-secondary' : '' }}" href="{{ route('categories.create') }}">
                                Add Category
                            </a>
                        </li>
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('categories.list') ? 'active bg-secondary' : '' }}" href="{{ route('categories.list') }}">
                                Category List
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- Products -->
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ is_current_route(['products.create','products.list']) ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#collapseProducts" role="button" aria-expanded="false" aria-controls="collapseProducts">
                    <div class="d-flex align-items-center flex-grow-0">
                        <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                            <i class="fas fa-boxes fa-lg"></i> <!-- Or SVG icon like in Users -->
                        </div>
                        <span class="nav-link-text ms-1">Products</span>
                    </div>
                    <i class="fas fa-chevron-down small ms-auto"></i>
                </a>
                <div class="collapse {{ is_current_route(['products.create','products.list']) ? 'show' : '' }}" id="collapseProducts">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('products.create') ? 'active bg-secondary' : '' }}" href="{{ route('products.create') }}">
                                Add Product
                            </a>
                        </li>
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('products.list') ? 'active bg-secondary' : '' }}" href="{{ route('products.list') }}">
                                Product List
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- Orders -->
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ is_current_route(['orders.create','orders.list']) ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#collapseOrders" role="button" aria-expanded="false" aria-controls="collapseOrders">
                    <div class="d-flex align-items-center flex-grow-0">
                        <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                            <i class="fas fa-tags fa-lg"></i> <!-- Or SVG icon like in Users -->
                        </div>
                        <span class="nav-link-text ms-1">Orders</span>
                    </div>
                    <i class="fas fa-chevron-down small ms-auto"></i>
                </a>
                <div class="collapse {{ is_current_route(['orders.create','orders.list']) ? 'show' : '' }}" id="collapseOrders">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('orders.create') ? 'active bg-secondary' : '' }}" href="{{ route('orders.create') }}">
                                Add Order
                            </a>
                        </li>
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('orders.list') ? 'active bg-secondary' : '' }}" href="{{ route('orders.list') }}">
                                Order List
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- Coupons -->
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ is_current_route(['coupons.create','coupons.list']) ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#collapseCoupons" role="button" aria-expanded="false" aria-controls="collapseCoupons">
                    <div class="d-flex align-items-center flex-grow-0">
                        <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                            <i class="fas fa-tags fa-lg"></i> <!-- Or SVG icon like in Users -->
                        </div>
                        <span class="nav-link-text ms-1">Coupons</span>
                    </div>
                    <i class="fas fa-chevron-down small ms-auto"></i>
                </a>
                <div class="collapse {{ is_current_route(['coupons.create','coupons.list']) ? 'show' : '' }}" id="collapseCoupons">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('coupons.create') ? 'active bg-secondary' : '' }}" href="{{ route('coupons.create') }}">
                                Add Coupon
                            </a>
                        </li>
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('coupons.list') ? 'active bg-secondary' : '' }}" href="{{ route('coupons.list') }}">
                                Coupon List
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            
            <!-- Bookings -->
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ is_current_route(['bookings.create','bookings.list']) ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#collapseBookings" role="button" aria-expanded="false" aria-controls="collapseBookings">
                    <div class="d-flex align-items-center flex-grow-0">
                        <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                            <i class="fas fa-tags fa-lg"></i> <!-- Or SVG icon like in Users -->
                        </div>
                        <span class="nav-link-text ms-1">Bookings</span>
                    </div>
                    <i class="fas fa-chevron-down small ms-auto"></i>
                </a>
                <div class="collapse {{ is_current_route(['bookings.create','bookings.list']) ? 'show' : '' }}" id="collapseBookings">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('bookings.create') ? 'active bg-secondary' : '' }}" href="{{ route('bookings.create') }}">
                                Add Booking
                            </a>
                        </li>
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('bookings.list') ? 'active bg-secondary' : '' }}" href="{{ route('bookings.list') }}">
                                Booking List
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- Payment Gateways -->
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center {{ is_current_route(['payment_gateways.create','payment_gateways.list']) ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#collapsePaymnetGateways" role="button" aria-expanded="false" aria-controls="collapsePaymnetGateways">
                    <div class="d-flex align-items-center flex-grow-0">
                        <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                            <i class="fas fa-tags fa-lg"></i> <!-- Or SVG icon like in Users -->
                        </div>
                        <span class="nav-link-text ms-1">Paymnet Gateways</span>
                    </div>
                    <i class="fas fa-chevron-down small ms-auto"></i>
                </a>
                <div class="collapse {{ is_current_route(['payment_gateways.create','payment_gateways.list']) ? 'show' : '' }}" id="collapsePaymnetGateways">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('payment_gateways.create') ? 'active bg-secondary' : '' }}" href="{{ route('payment_gateways.create') }}">
                                Add Payment Gateway
                            </a>
                        </li>
                        <li class="nav-item my-1">
                            <a class="nav-link text-white py-2 {{ is_current_route('payment_gateways.list') ? 'active bg-secondary' : '' }}" href="{{ route('payment_gateways.list') }}">
                                Payment Gateway List
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- Wishlist -->
            <li class="nav-item">
                <a class="nav-link {{ is_current_route('wishlists') ? 'active' : '' }}" href="{{ route('wishlists.list') }}">
                    <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg width="30px" height="30px" viewBox="0 0 48 48" version="1.1"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <title>wishlist</title>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Wishlist</span>
                </a>
            </li>
            <!-- Cart Items -->
            <li class="nav-item">
                <a class="nav-link {{ is_current_route('cartitems') ? 'active' : '' }}" href="{{ route('cartitems.list') }}">
                    <div class="icon icon-shape icon-sm px-0 text-center d-flex align-items-center justify-content-center">
                        <svg width="30px" height="30px" viewBox="0 0 48 48" version="1.1"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <title>cartitems</title>
                        </svg>
                    </div>
                    <span class="nav-link-text ms-1">Cart Items</span>
                </a>
            </li>
        </ul>
    </div>
</aside>