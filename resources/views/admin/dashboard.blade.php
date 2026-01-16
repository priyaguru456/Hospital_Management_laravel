<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-blue-600 text-white p-6 rounded-xl shadow">
                <h3 class="text-2xl font-bold">{{ $patients }}</h3>
                <p>Patients</p>
            </div>

            <div class="bg-green-600 text-white p-6 rounded-xl shadow">
                <h3 class="text-2xl font-bold">{{ $doctors }}</h3>
                <p>Doctors</p>
            </div>

            <div class="bg-purple-600 text-white p-6 rounded-xl shadow">
                <h3 class="text-2xl font-bold">{{ $appointments }}</h3>
                <p>Appointments</p>
            </div>

        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('admin.doctors') }}"
               class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Manage Doctors
            </a>
        </div>
    </div>
</x-app-layout>
