<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $bookings = auth()->user()->bookings()->with('room')->latest()->get();
        $reviews  = auth()->user()->reviews()->latest()->get();

        return view('dashboard', compact('bookings', 'reviews'));
    }
}
