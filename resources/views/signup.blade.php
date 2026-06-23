<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #63a4e6; padding: 50px;">
    <div class="container" style="max-width: 500px; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
    <div class="rounded-shadow-lg p-4" style="background-color: #5ed9f1; padding: 20px; border-radius: 10px;">
          <div class="d-flex justify-content-center align-items-center mb-4">
           <h1 class="text-center font-calibri" style="color: #333;">Create Your Account</h1>
          </div>
    <!-- Display Validation Errors if any -->
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/signup" method="POST">
        <!-- CRITICAL: This protection tag is required by Laravel -->
        @csrf 

        <div>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div><br>

        <div>
            <label>Email Address:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div><br>

        <div>
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </div><br>

        <div>
            <label>Confirm Password:</label><br>
            <input type="password" name="password_confirmation" required>
        </div><br>
        <div class="mb-3">
        
        <input type="submit" class="btn btn-primary" value="Register Now">
        <a href="/login" class="btn btn-link">Already have an account? Log In</a>
        </div>
    </form>
</div>
</div> 
</body>
</html>
