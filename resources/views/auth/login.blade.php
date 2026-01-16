<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">

        <h2>User Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- EMAIL -->
            <label>Email Address</label>
            <input type="email" name="email" placeholder="example@gmail.com" required>

            <!-- PASSWORD -->
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>

            <button type="submit">Login</button>
        </form>

        <div class="auth-links">
            <p>Don’t have an account?</p>
            <a href="{{ route('register') }}">Register here</a>
        </div>

    </div>
</div>

</body>
</html>
