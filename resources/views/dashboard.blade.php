<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            User Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">

            <a href="{{ route('appointments.index') }}"
               class="bg-white p-6 rounded-xl shadow hover:shadow-lg">
                <h3 class="text-xl font-bold text-blue-600">📅 Book Appointment</h3>
                <p class="text-gray-600 mt-2">Schedule doctor visits easily</p>
            </a>

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-bold text-green-600">👤 Profile</h3>
                <p class="text-gray-600 mt-2">Manage your account</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-bold text-purple-600">💊 Health Tips</h3>
                <p class="text-gray-600 mt-2">Stay healthy & informed</p>
            </div>

        </div>
    </div>
</x-app-layout>
