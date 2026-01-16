<x-guest-layout>
<div class="auth-container">
    <div class="auth-card">
        <h1>Forgot Password</h1>

        @if(session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <input type="email" name="email" placeholder="Enter your email" class="input-field" required>
            <button type="submit" class="btn btn-primary btn-full mt-4">Send Reset Link</button>
        </form>

        <div class="auth-note">
            <a href="{{ route('login') }}">Back to Login</a>
        </div>
    </div>
</div>
</x-guest-layout>
