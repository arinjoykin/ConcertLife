<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Request;

class ConcertController extends Controller
{
    public function index()
    {
        return view('home', ['concerts' => Concert::orderBy('concert_date')->get()]);
    }

    public function admin()
    {
        return view('admin', ['concerts' => Concert::orderBy('concert_date')->get()]);
    }

    public function apiList()
    {
        return response()->json(Concert::orderBy('concert_date')->get());
    }

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'concert_date' => 'required|date',
            'venue' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'total_tickets' => 'required|integer|min:1',
        ]);
        $validated['available_tickets'] = $validated['total_tickets'];
        $concert = Concert::create($validated);
        return response()->json($concert, 201);
    }

    public function apiUpdate(Request $request, Concert $concert)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'concert_date' => 'required|date',
            'venue' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'total_tickets' => 'required|integer|min:1',
        ]);
        
        $booked = $concert->bookings()->where('status', 'confirmed')->sum('quantity');
        $validated['available_tickets'] = max(0, $validated['total_tickets'] - $booked);
        
        $concert->update($validated);
        return response()->json($concert);
    }

    public function apiDestroy(Concert $concert)
    {
        $concert->delete();
        return response()->json(['ok' => true]);
    }
}