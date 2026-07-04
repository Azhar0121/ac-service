<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $statistics = [

            'total_booking' =>
                $user->bookings()->count(),

            'pending' =>
                $user->bookings()
                ->where('status', 'Pending')
                ->count(),

            'diproses' =>
                $user->bookings()
                ->whereIn('status', ['Diproses', 'Teknisi Berangkat'])
                ->count(),

            'selesai' =>
                $user->bookings()
                ->where('status', 'Selesai')
                ->count(),

        ];

        $latestBookings = $user->bookings()
            ->with('service')
            ->latest()
            ->take(5)
            ->get();

        return view(
            'user.dashboard',
            compact(
                'user',
                'statistics',
                'latestBookings'
            )
        );
    }
}