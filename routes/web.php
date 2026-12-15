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

// --- Возврат билетов ---
Route::get('/refund', fn() => view('refund'))->name('refund');

Route::post('/refund', function (Request $request) {
    $request->validate([
        'order_id' => 'required|string',
        'contact'  => 'required|string',
    ]);

    $orderId = ltrim(trim($request->order_id), '#');
    $contact = trim($request->contact);
    $phoneClean = preg_replace('/\D+/', '', $contact);

    $booking = Booking::where('id', $orderId)
        ->where(function ($q) use ($contact, $phoneClean) {
            $q->whereRaw('LOWER(customer_email) = ?', [strtolower($contact)])
              ->orWhere('customer_phone', $contact)
              ->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(customer_phone, ' ', ''), '-', ''), '(', ''), ')', '') LIKE ?", ['%' . $phoneClean . '%']);
        })
        ->first();

    if (!$booking) {
        return back()->withErrors(['order_id' => 'Заказ не найден'])->withInput();
    }

    if ($booking->status === 'cancelled') {
        return back()->withErrors(['order_id' => 'Заказ уже отменён'])->withInput();
    }

    // Нельзя вернуть билет на прошедший концерт (архив)
    if (!$booking->concert || \Carbon\Carbon::parse($booking->concert->concert_date)->lessThan(now()->startOfDay())) {
        return back()->withErrors(['order_id' => 'Возврат билета на прошедшее мероприятие невозможен'])->withInput();
    }

    \Illuminate\Support\Facades\DB::transaction(function () use ($booking) {
        $booking->update(['status' => 'cancelled']);
        if ($booking->concert) {
            $booking->concert->increment('available_tickets', $booking->quantity);
        }
    });

    return back()->with('success', 'Возврат оформлен. Место освобождено. Деньги вернутся в течение 24 часов.');
})->name('refund.submit');

// --- Помощь / FAQ ---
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
    if ($request->password === '123') {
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

    Route::post('/admin/messages/{message}/reply', function (Request $request, SupportMessage $message) {
        $request->validate(['reply' => 'required|string']);

        $message->update([
            'reply' => $request->reply,
            'status' => 'answered',
        ]);

        return response()->json(['success' => true]);
    })->name('admin.messages.reply');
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

        // Проверка, что билетов хватает
        if ($concert->available_tickets < count($request->seats)) {
            return response()->json(['error' => 'Недостаточно доступных билетов'], 422);
        }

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

        // Уменьшаем счётчик доступных билетов на количество забронированных мест
        $concert->decrement('available_tickets', count($request->seats));

        return response()->json(['success' => true, 'bookings' => $created]);
    })->name('api.bookings.store');

    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'apiCancel']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'apiDestroy']);
});