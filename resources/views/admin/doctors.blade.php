<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Manage Doctors
        </h2>
    </x-slot>

    <div class="py-10 max-w-5xl mx-auto">

        <div class="bg-white p-6 rounded-xl shadow mb-6">
            <form method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input name="name" placeholder="Doctor Name" class="border p-2 rounded">
                    <input name="specialization" placeholder="Specialization" class="border p-2 rounded">
                    <input name="phone" placeholder="Phone" class="border p-2 rounded">
                </div>
                <button class="mt-4 px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Add Doctor
                </button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-lg font-bold mb-4">Doctor List</h3>
            @foreach($doctors as $doctor)
                <div class="border-b py-2">
                    {{ $doctor->name }} — {{ $doctor->specialization }}
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>
