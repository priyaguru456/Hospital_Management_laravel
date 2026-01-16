<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Appointments
        </h2>
    </x-slot>

    <div class="py-10 max-w-5xl mx-auto">

        <div class="bg-white p-6 rounded-xl shadow mb-6">
            <h3 class="text-lg font-bold mb-4">Book Appointment</h3>

            <form method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <select name="doctor_id" class="border p-2 rounded">
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                        @endforeach
                    </select>

                    <input type="date" name="date" class="border p-2 rounded">

                    <button class="bg-blue-600 text-white rounded px-6 py-2 hover:bg-blue-700">
                        Book
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-lg font-bold mb-4">Your Appointments</h3>

            @foreach($appointments as $app)
                <div class="border-b py-2">
                    {{ $app->date }} —
                    <span class="text-blue-600">{{ $app->status }}</span>
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>
