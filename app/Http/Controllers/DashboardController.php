<?php

namespace App\Http\Controllers;

use App\Appointment;
use App\User;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('users.admin.dashboard', [
            'totalUsers' => User::count(),
            'totalDoctors' => User::where('type', 'doctor')->count(),
            'totalAppointments' => Appointment::count(),
            'users' => User::latest()->take(10)->get(),
        ]);
    }
}