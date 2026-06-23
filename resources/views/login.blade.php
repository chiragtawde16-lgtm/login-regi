<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Laravel security token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://jsdelivr.net" rel="stylesheet">
    
    <!-- LINK TO YOUR LOCAL JQUERY FILE -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
</head>
<body style="background-color: #63a4e6; padding: 30px;">

    <div class="container mt-5" style="background-color: #5ed9f1; padding: 100px;">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="rounded-shadow-lg p-4" style="background-color: #63a4e6; padding: 20px; border-radius: 10px;">
                    <div style="background-color: white; padding: 10px;">
                        <h5 class="card-title text-center font-calibri" style="color: #0f95e3;">Login</h5>
                        
                        <form id="loginForm" action="/login" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">LOGIN</button>
                            <a href="/signup" class="btn btn-link">Don't have an account? Sign Up</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- YOUR JQUERY CODE -->
    <script>
        $(document).ready(function() {
            // Setup security headers for Laravel
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Visual Success Check
            $(".card-title").after('<div id="jq-banner" style="background: #d4edda; color: #155724; padding: 10px; margin: 15px 0; border-radius: 5px; text-align: center; font-weight: bold; border: 1px solid #c3e6cb;">✓ jQuery is successfully running locally!</div>');

            // Intercept form click
            $('#loginForm').on('submit', function(e) {
                e.preventDefault(); // Stop normal page reload
                $("#jq-banner").text("🚀 Click caught! Ready for your login logic.")
                               .css({"background": "#fff3cd", "color": "#856404", "border-color": "#ffeeba"});
            });
        });
    </script>

</body>
</html>
