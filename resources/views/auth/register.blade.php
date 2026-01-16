<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">

        <h2>User Register</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- NAME -->
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>

            <!-- EMAIL -->
            <label>Email Address</label>
            <input type="email" name="email" placeholder="example@gmail.com" required>

            <!-- PASSWORD -->
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>

            <!-- CONFIRM PASSWORD -->
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" placeholder="Re-enter password" required>

            <button type="submit">Register</button>
        </form>

        <div class="auth-links">
            <p>Already have an account?</p>
            <a href="{{ route('login') }}">Login here</a>
        </div>

    </div>
</div>

</body>
</html>
