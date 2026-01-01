<x-guest-layout>
     <style>
        .otp-input-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }
        .otp-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 1.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
            box-shadow: none;
        }
        .otp-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
    </style>
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-md-6 d-flex flex-column mx-auto">
                            <div class="card card-plain mt-8">
                                <div class="card-header pb-0 text-left bg-transparent text-center">
                                    <h3 class="font-weight-black text-dark display-6">Admin Login</h3>
                                    <p className="text-muted text-center small mb-2">
                                        Please enter the 4-digit OTP sent to your registered mobile number or email address.
                                    </p>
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
                                    <form id="otpForm" action="{{ route('verify-otp') }}" method="POST">
                                        @csrf
                                        <div class="otp-input-container">
                                            <input type="text" class="otp-input" maxlength="1" name="otp[]" data-next="1">
                                            <input type="text" class="otp-input" maxlength="1" name="otp[]" data-next="2">
                                            <input type="text" class="otp-input" maxlength="1" name="otp[]" data-next="3">
                                            <input type="text" class="otp-input" maxlength="1" name="otp[]" data-next="submit">
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" id="verifyBtn" class="btn btn-dark w-100 mt-4 mb-3">Verify OTP</button>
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
    document.querySelectorAll('.otp-input').forEach((input, index, inputs) => {
        input.addEventListener('input', (e) => {
            const next = input.dataset.next;
            if (next !== 'submit' && e.target.value !== '') {
                inputs[index + 1].focus();
            }
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace' && input.value === '' && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });
    });
</script>
<script>
    $(function() {
        $("#otpForm").on("submit", function(e) {
            e.preventDefault();

            let form = $(this);
            let btn = $("#verifyBtn");
            let msgBox = $("#responseMessage");

            btn.prop("disabled", true).text("Verifying...");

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
                    btn.prop("disabled", false).text("login");
                }
            });
        });
    });
</script>