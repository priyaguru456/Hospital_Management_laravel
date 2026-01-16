<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Appointment;

class AdminController extends Controller
{
    public function dashboard()
    {
        // ✅ Safe counts (no crash even if table empty)
        $patients = User::where('role', 'user')->exists()
            ? User::where('role', 'user')->count()
            : 0;

        $doctors = class_exists(Doctor::class)
            ? Doctor::count()
            : 0;

        $appointments = class_exists(Appointment::class)
            ? Appointment::count()
            : 0;

        return view('admin.dashboard', [
            'patients' => $patients,
            'doctors' => $doctors,
            'appointments' => $appointments,
        ]);
    }
}
