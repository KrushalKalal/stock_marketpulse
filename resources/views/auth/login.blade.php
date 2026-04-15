<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Admin Login</title>
    <link rel="icon" href="{{ asset('admin/img/favicon.jpg') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('admin/css/login.css') }}">

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- Toastr CSS & JS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</head>

<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Welcome Back</h1>
            <p>Please sign in to your account</p>
        </div>

        <form class="login-form" id="loginForm">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                    placeholder="Enter your password">
                <button type="button" class="password-toggle" id="togglePassword">Show</button>
            </div>

            <div class="remember-forgot">
                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>
                <a href="#" class="forgot-password">Forgot password?</a>
            </div>
            <button type="submit" class="login-button" id="loginButton">
                <span id="buttonText">Sign In</span>
                <span class="spinner-border spinner-border-sm text-light ms-2 d-none" role="status" id="loginLoader">
                    <span class="visually-hidden"></span>
                </span>
            </button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#togglePassword').on('click', function() {
                let input = $('#password');
                let type = input.attr('type') === 'password' ? 'text' : 'password';
                input.attr('type', type);
                $(this).text(type === 'password' ? 'Show' : 'Hide');
            });
        });

        $('#loginForm').on('submit', function(e) {
            e.preventDefault();

            // Show loader and disable button
            $('#loginButton').attr('disabled', true);
            $('#loginLoader').removeClass('d-none');
            $('#buttonText').text('Signing In...');

            $.ajax({
                url: "{{ route('login.submit') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        setTimeout(function() {
                            window.location.href = response.redirect_url;
                        }, 1000);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) { // Validation errors
                        let errors = xhr.responseJSON.errors;
                        for (let field in errors) {
                            toastr.error(errors[field][0]);
                        }
                    } else if (xhr.status === 401) { // Unauthorized / invalid login
                        if (xhr.responseJSON.errors && xhr.responseJSON.errors.email) {
                            toastr.error(xhr.responseJSON.errors.email[0]);
                        } else if (xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error('Unauthorized. Please try again!');
                        }
                    } else {
                        toastr.error('Something went wrong. Please try again!');
                    }
                },
                complete: function() {
                    // Hide loader and enable button
                    $('#loginButton').attr('disabled', false);
                    $('#loginLoader').addClass('d-none');
                    $('#buttonText').text('Sign In');
                }
            });
        });
    </script>
</body>

</html>
