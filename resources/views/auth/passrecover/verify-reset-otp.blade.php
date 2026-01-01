<x-guest-layout>
    <div class="container position-sticky z-index-sticky top-0">
        <div class="row">
            <div class="col-12">
                <x-guest.sidenav-guest />
            </div>
        </div>
    </div>

    <main class="main-content mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-md-6 d-flex flex-column mx-auto">
                            <div class="card card-plain mt-8">
                                <div class="card-header pb-0 text-left bg-transparent">
                                    <h3 class="font-weight-black text-dark display-6 text-center">Verify OTP</h3>
                                    <p class="mb-0 text-center">Enter the 4-digit OTP sent to your email</p>
                                </div>

                                {{-- Error / Status Messages --}}
                                @if (session('status'))
                                    <div class="alert alert-info text-sm text-center">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                @if (session('error'))
                                    <div class="alert alert-danger text-sm text-center">
                                        {{ session('error') }}
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger text-sm text-center">
                                        @foreach ($errors->all() as $error)
                                            {{ $error }}
                                        @endforeach
                                    </div>
                                @endif

                                <div class="card-body">
                                    <form role="form" action="{{ url('/verify-reset-otp') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <input type="text" class="form-control text-center" name="otp"
                                                maxlength="4" placeholder="Enter 4-digit OTP" required>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="my-4 mb-2 btn btn-dark btn-lg w-100">
                                                Verify OTP
                                            </button>
                                        </div>
                                    </form>

                                    {{-- Optional resend link --}}
                                    <div class="text-center">
                                        <form action="{{ url('/forgot-password') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="email" value="{{ session('reset_email') }}">
                                            <button type="submit" class="btn btn-link text-dark p-0">
                                                Resend OTP
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="position-absolute w-40 top-0 end-0 h-100 d-md-block d-none">
                                <div class="oblique-image position-absolute fixed-top ms-auto h-100 z-index-0 bg-cover ms-n8"
                                    style="background-image:url('../assets/img/image-sign-in.jpg')">
                                    <div
                                        class="blur mt-12 p-4 text-center border border-white border-radius-md position-absolute fixed-bottom m-4">
                                        <h2 class="mt-3 text-dark font-weight-bold">Welcome back to your secure account</h2>
                                        <h6 class="text-dark text-sm mt-5">Copyright © {{ date('Y') }} Finsova Fintech Private Limited.</h6>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
