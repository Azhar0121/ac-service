<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingHistoryController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('service')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        abort_if(
            $booking->user_id !== Auth::id(),
            403
        );

        $booking->load('service');
        return view(
            'user.bookings.show',
            compact('booking')
        );
    }
}