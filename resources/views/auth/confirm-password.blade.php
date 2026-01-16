<x-guest-layout>
<div class="auth-container">
    <div class="auth-card">
        <h1>Confirm Password</h1>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            <input type="password" name="password" placeholder="Confirm Password" class="input-field" required>
            <button type="submit" class="btn btn-primary btn-full mt-4">Confirm Password</button>
        </form>
    </div>
</div>
</x-guest-layout>
