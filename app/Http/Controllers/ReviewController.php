<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|min:5',
        ]);

        auth()->user()->reviews()->create([
            'content' => $request->content,
        ]);

        return back()->with('success', 'Отзыв добавлен!');
    }
}
