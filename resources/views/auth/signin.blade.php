<x-guest-layout>
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-md-6 d-flex flex-column mx-auto">
                            <div class="card card-plain mt-8">
                                <div class="card-header pb-0 text-left bg-transparent text-center">
                                    <h3 class="font-weight-black text-dark display-6">Admin Login</h3>
                                </div>
                                <div class="text-center">
                                    @if (session('status'))
                                    <div class="mb-4 font-medium text-sm text-green-600">
                                        {{ session('status') }}
                                    </div>
                                    @endif
                                    @error('message')
                                    <div class="alert alert-danger text-sm" role="alert">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="card-body">
                                    <form role="form" class="text-start" method="POST" action="{{ url('signin') }}" id="adminLoginForm">
                                        @csrf
                                        <div id="step-login">
                                            <label>Username/Email/Mobile</label>
                                            <div class="mb-3">
                                                <input type="text" id="identifier" name="identifier" class="form-control" placeholder="Enter your Username/Email/Mobile" required>
                                            </div>

                                            <label>Password</label>
                                            <div class="mb-1">
                                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                                            </div>
                                        </div>
                                        <p class="text-sm text-end mb-0"><a href="{{ url('/forgot-password') }}">Forgot Password?</a></p>

                                        <div id="step-otp" style="display:none;">
                                            <label>Enter OTP</label>
                                            <div class="mb-3">
                                                <input type="text" id="otp" name="otp" class="form-control" placeholder="4-digit OTP">
                                            </div>
                                        </div>

                                        <div id="responseMessage" class="mt-2"></div>

                                        <div class="text-center">
                                            <button type="submit" id="loginBtn" class="btn btn-dark w-100 mt-4 mb-3">Sign in</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="position-absolute w-40 top-0 end-0 h-100 d-md-block d-none">
                                <div class="oblique-image position-absolute fixed-top ms-auto h-100 z-index-0 bg-cover ms-n8"
                                    style="background-image:url('../assets/img/image-sign-in.jpg')">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function() {
        $("#adminLoginForm").on("submit", function(e) {
            e.preventDefault();

            let form = $(this);
            let btn = $("#loginBtn");
            let msgBox = $("#responseMessage");

            btn.prop("disabled", true).text("Signing in...");

            $.ajax({
                url: form.attr("action"),
                method: "POST",
                data: form.serialize(),
                success: function(response) {
                    if (response.status) {
                        msgBox.html("<p class='text-success'>Login successful. Redirecting...</p>");
                        window.location.href = response.redirect;
                    } else {
                        msgBox.html("<p class='text-danger'>" + response.message + "</p>");
                    }
                },
                error: function(xhr) {
                    let message = "Login failed. Please try again.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    msgBox.html("<p class='text-danger'>" + message + "</p>");
                },
                complete: function() {
                    btn.prop("disabled", false).text("Sign in");
                }
            });
        });
    });
</script>