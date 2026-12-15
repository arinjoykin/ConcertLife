<?php

use App\Http\Controllers\ConcertController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Concert;
use App\Models\SupportMessage;

// --- Публичные страницы ---
Route::get('/', [ConcertController::class, 'index'])->name('home');
Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');

// Помощь / FAQ
Route::get('/help', function () {
    return view('help');
})->name('help');

Route::post('/help', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string',
    ]);
    SupportMessage::create($request->only('name', 'email', 'message'));
    return back()->with('success', 'Вопрос отправлен!');
})->name('help.send');

// --- Вход в админку ---
Route::get('/login', function () {
    return view('login');
})->name('admin.login');

Route::post('/login', function (Request $request) {
    if ($request->password === 'admin123') {
        session(['is_admin' => true]);
        return redirect()->route('admin');
    }
    return back()->withErrors(['password' => 'Неверный пароль']);
})->name('admin.login.submit');

Route::post('/logout', function () {
    session()->forget('is_admin');
    return redirect()->route('home');
})->name('admin.logout');

// --- Админка (только для админа) ---
Route::middleware('admin')->group(function () {
    Route::get('/admin', [ConcertController::class, 'admin'])->name('admin');

    Route::get('/admin/messages', function () {
        $messages = SupportMessage::latest()->get();
        return view('admin-messages', compact('messages'));
    })->name('admin.messages');
});

// --- API ---
Route::prefix('api')->group(function () {
    Route::get('/concerts', [ConcertController::class, 'apiList']);
    Route::post('/concerts', [ConcertController::class, 'apiStore']);
    Route::put('/concerts/{concert}', [ConcertController::class, 'apiUpdate']);
    Route::delete('/concerts/{concert}', [ConcertController::class, 'apiDestroy']);

    Route::get('/concerts/{concert}/booked-seats', function (Concert $concert) {
        $booked = Booking::where('concert_id', $concert->id)
            ->where('status', 'confirmed')
            ->get()
            ->map(fn($b) => ['row' => $b->row, 'seat' => $b->seat]);
        return response()->json($booked);
    })->name('api.booked-seats');

    Route::post('/bookings', function (Request $request) {
        $request->validate([
            'concert_id' => 'required|exists:concerts,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'seats' => 'required|array|min:1',
            'seats.*.row' => 'required|integer|min:1',
            'seats.*.seat' => 'required|integer|min:1',
            'seats.*.price' => 'required|integer|min:0',
        ]);

        $concert = Concert::findOrFail($request->concert_id);

        foreach ($request->seats as $s) {
            $exists = Booking::where('concert_id', $concert->id)
                ->where('row', $s['row'])
                ->where('seat', $s['seat'])
                ->where('status', 'confirmed')
                ->exists();

            if ($exists) {
                return response()->json([
                    'error' => "Место (ряд {$s['row']}, место {$s['seat']}) уже занято"
                ], 422);
            }
        }

        $created = [];
        foreach ($request->seats as $s) {
            $created[] = Booking::create([
                'concert_id' => $concert->id,
                'customer_name' => $request->name,
                'customer_email' => $request->email,
                'customer_phone' => $request->phone,
                'quantity' => 1,
                'total_price' => $s['price'] ?? $concert->price ?? 4000,
                'status' => 'confirmed',
                'row' => $s['row'],
                'seat' => $s['seat'],
            ]);
        }

        return response()->json(['success' => true, 'bookings' => $created]);
    })->name('api.bookings.store');

    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'apiCancel']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'apiDestroy']);
});