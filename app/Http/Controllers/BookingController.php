<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(Service $service)
    {
        return view('booking.create', compact('service'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'service_id' => 'required|exists:services,id',

            'booking_date' => 'required|date|after_or_equal:today',

            'booking_time' => 'required',

            'customer_name' => 'required|max:100',

            'customer_phone' => 'required|max:20',

            'customer_address' => 'required',

            'notes' => 'nullable|max:1000',

        ]);

        $bookingCode = 'CB-' .
            now()->format('Ymd') .
            '-' .
            str_pad(
                Booking::count() + 1,
                4,
                '0',
                STR_PAD_LEFT
            );

        Booking::create([

            'booking_code' => $bookingCode,

            'user_id' => Auth::id(),

            'service_id' => $validated['service_id'],

            'booking_date' => $validated['booking_date'],

            'booking_time' => $validated['booking_time'],

            'customer_name' => $validated['customer_name'],

            'customer_phone' => $validated['customer_phone'],

            'customer_address' => $validated['customer_address'],

            'notes' => $validated['notes'],

            'status' => 'Pending',

        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Booking berhasil dibuat.');
    }
}