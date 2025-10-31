<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'date'  => 'required|date',
            'time'  => 'required',
        ]);

        // Store data in database
        DB::table('appointments')->insert([
            'name'  => $validated['name'],
            'phone' => $validated['phone'],
            'date'  => $validated['date'],
            'time'  => $validated['time'],
            'created_at' => now(),
        ]);

        // (Optional) Send confirmation SMS here using Twilio or Fast2SMS API

        return back()->with('success', 'Your appointment has been booked successfully!');
    }
    // ✅ NEW METHOD: Show all appointments
    public function index()
    {
        $appointments = Appointment::orderBy('date', 'asc')->get();
        return view('admin.appointments', compact('appointments'));
    }
}
