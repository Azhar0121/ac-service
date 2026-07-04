<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBooking' => Booking::count(),
            'pending' => Booking::where('status', 'Pending')->count(),
            'completed' => Booking::where('status', 'Selesai')->count(),
            'totalUsers' => User::where('role', 'user')->count(),
            'latestBookings' => Booking::with('service')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}