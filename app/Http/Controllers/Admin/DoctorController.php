<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // Show all doctors
    public function index()
    {
        $doctors = Doctor::all();
        return view('admin.doctors', compact('doctors'));
    }

    // Store new doctor
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        Doctor::create([
            'name' => $request->name,
            'specialization' => $request->specialization,
            'phone' => $request->phone,
        ]);

        return redirect()->back()->with('success', 'Doctor added successfully');
    }
}
