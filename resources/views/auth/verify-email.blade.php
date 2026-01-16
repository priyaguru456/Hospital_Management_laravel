<x-guest-layout>
<div class="auth-container">
    <div class="auth-card">
        <h1>Verify Your Email</h1>

        <p>Please check your email and click the verification link.</p>

        @if(session('status') == 'verification-link-sent')
            <div class="alert-success">
                A new verification link has been sent to your email address.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-full mt-4">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-danger btn-full mt-2">Logout</button>
        </form>
    </div>
</div>
</x-guest-layout>
