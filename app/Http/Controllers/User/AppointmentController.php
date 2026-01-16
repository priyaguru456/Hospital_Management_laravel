<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    // Show appointment page
    public function index()
    {
        $doctors = Doctor::all();

        $appointments = Appointment::where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->get();

        return view('user.appointments', compact(
            'doctors',
            'appointments'
        ));
    }

    // Book appointment
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        Appointment::create([
            'user_id' => Auth::id(),
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Appointment booked successfully');
    }
}
