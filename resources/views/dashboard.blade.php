<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
    <h1 class="card-title">Welcome, {{ Auth::user()->name }}!</h1>
    <p class="card-text">You are successfully logged into your account.</p>
            </div>
        </div>

    <!-- Logout Form -->
    <form action="/logout" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">Log Out</button>
    </form>
</body>
</html>
