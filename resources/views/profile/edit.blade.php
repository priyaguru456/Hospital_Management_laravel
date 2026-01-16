<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            My Profile
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

            {{-- Success Message --}}
            @if (session('status'))
                <div class="mb-4 text-green-600 font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Update Profile --}}
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block font-semibold">Name</label>
                    <input type="text" name="name"
                        value="{{ auth()->user()->name }}"
                        class="w-full border rounded-lg p-2">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold">Email</label>
                    <input type="email" name="email"
                        value="{{ auth()->user()->email }}"
                        class="w-full border rounded-lg p-2">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold">Role</label>
                    <input type="text"
                        value="{{ auth()->user()->role }}"
                        readonly
                        class="w-full bg-gray-100 border rounded-lg p-2">
                </div>

                <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
                    Update Profile
                </button>
            </form>

            <hr class="my-6">

            {{-- Change Password --}}
            <h3 class="font-bold mb-3">Change Password</h3>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <input type="password" name="current_password"
                    placeholder="Current Password"
                    class="w-full border rounded-lg p-2 mb-3">

                <input type="password" name="password"
                    placeholder="New Password"
                    class="w-full border rounded-lg p-2 mb-3">

                <input type="password" name="password_confirmation"
                    placeholder="Confirm Password"
                    class="w-full border rounded-lg p-2 mb-3">

                <button class="bg-green-600 text-white px-4 py-2 rounded-lg">
                    Update Password
                </button>
            </form>

        </div>
    </div>
</x-app-layout>
