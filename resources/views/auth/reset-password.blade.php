<x-guest-layout>
<div class="auth-container">
    <div class="auth-card">
        <h1>Reset Password</h1>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <input type="email" name="email" value="{{ $request->email }}" placeholder="Email" class="input-field" required>
            <input type="password" name="password" placeholder="New Password" class="input-field" required>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" class="input-field" required>

            <button type="submit" class="btn btn-primary btn-full mt-4">Reset Password</button>
        </form>

        <div class="auth-note">
            <a href="{{ route('login') }}">Back to Login</a>
        </div>
    </div>
</div>
</x-guest-layout>
