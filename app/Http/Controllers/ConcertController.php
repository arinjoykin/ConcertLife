<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ConcertController extends Controller
{
    public function index()
    {
        $concerts = Concert::orderBy('concert_date')->get()->filter(function ($c) {
            return $c->concert_date && Carbon::parse($c->concert_date)->startOfDay()->greaterThanOrEqualTo(now()->startOfDay());
        })->values();

        return view('home', compact('concerts'));
    }

    public function admin()
    {
        $today = now()->startOfDay();
        $concerts = Concert::orderBy('concert_date')->get();

        $active = $concerts->filter(function ($c) use ($today) {
            return $c->concert_date && Carbon::parse($c->concert_date)->startOfDay()->greaterThanOrEqualTo($today);
        })->values();

        $archive = $concerts->filter(function ($c) use ($today) {
            return !$c->concert_date || Carbon::parse($c->concert_date)->startOfDay()->lessThan($today);
        })->values();

        return view('admin', compact('active', 'archive'));
    }

    public function apiList()
    {
        $concerts = Concert::orderBy('concert_date')->get()->filter(function ($c) {
            return $c->concert_date && Carbon::parse($c->concert_date)->startOfDay()->greaterThanOrEqualTo(now()->startOfDay());
        })->values();

        return response()->json($concerts);
    }

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'genre' => 'nullable|string|max:100',
            'pushkin_card' => 'nullable|boolean',
            'age_limit' => 'nullable|in:0+,6+,12+,16+,18+',
            'concert_date' => 'required|date',
            'venue' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'price' => 'nullable|numeric|min:0',
            'prices' => 'nullable|string',
            'total_tickets' => 'required|integer|min:1',
        ]);

        if (isset($validated['prices'])) {
            $pricesArray = array_map('intval', array_filter(array_map('trim', explode(',', $validated['prices'])), fn($v) => $v !== ''));
            $validated['prices'] = count($pricesArray) ? $pricesArray : null;
        }

        $validated['price'] = $validated['price'] ?? (isset($validated['prices'][0]) ? $validated['prices'][0] : 3200);
        $validated['pushkin_card'] = $request->boolean('pushkin_card');
        $validated['age_limit'] = $validated['age_limit'] ?? '0+';
        $validated['available_tickets'] = $validated['total_tickets'];

        $concert = Concert::create($validated);
        return response()->json($concert, 201);
    }

    public function apiUpdate(Request $request, Concert $concert)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'genre' => 'nullable|string|max:100',
            'pushkin_card' => 'nullable|boolean',
            'age_limit' => 'nullable|in:0+,6+,12+,16+,18+',
            'concert_date' => 'required|date',
            'venue' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'price' => 'nullable|numeric|min:0',
            'prices' => 'nullable|string',
            'total_tickets' => 'required|integer|min:1',
        ]);

        if (isset($validated['prices'])) {
            $pricesArray = array_map('intval', array_filter(array_map('trim', explode(',', $validated['prices'])), fn($v) => $v !== ''));
            $validated['prices'] = count($pricesArray) ? $pricesArray : null;
        }

        if (!isset($validated['price'])) {
            unset($validated['price']);
        }

        $validated['pushkin_card'] = $request->boolean('pushkin_card');
        $validated['age_limit'] = $validated['age_limit'] ?? '0+';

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