<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        $rooms = Room::all();
        return view('booking-create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'start_time'     => 'required|date',
            'payment_method' => 'required',
        ]);

        auth()->user()->bookings()->create([
            'room_id'        => $request->room_id,
            'start_time'     => $request->start_time,
            'payment_method' => $request->payment_method,
            'status'         => 'new',
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка на бронирование отправлена!');
    }
}
