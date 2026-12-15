<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Concert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('concert')->orderByDesc('created_at')->get();
        $today = now()->startOfDay(); // сегодня 00:00

        // Предстоящие: подтверждённые и дата концерта >= сегодня (по календарной дате)
        $upcoming = $bookings->filter(function ($b) use ($today) {
            if ($b->status !== 'confirmed') return false;
            if (!$b->concert || !$b->concert->concert_date) return false;

            $concertDate = Carbon::parse($b->concert->concert_date)->startOfDay();
            return $concertDate->greaterThanOrEqualTo($today);
        });

        // Архивные: отменённые ИЛИ дата концерта < сегодня
        $archive = $bookings->filter(function ($b) use ($today) {
            if ($b->status !== 'confirmed') return true;
            if (!$b->concert || !$b->concert->concert_date) return true;

            $concertDate = Carbon::parse($b->concert->concert_date)->startOfDay();
            return $concertDate->lessThan($today);
        });

        return view('bookings', compact('upcoming', 'archive'));
    }

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'concert_id' => 'required|exists:concerts,id',
            'name' => 'required|min:2|string',
            'email' => 'required|email',
            'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'quantity' => 'required|integer|min:1',
        ]);

        $concert = Concert::findOrFail($validated['concert_id']);

        if ($validated['quantity'] > $concert->available_tickets) {
            return response()->json(['error' => 'Вы пытаетесь купить больше билетов, чем есть в наличии'], 400);
        }

        try {
            DB::beginTransaction();
            
            $total = $concert->price * $validated['quantity'];
            
            Booking::create([
                'concert_id' => $concert->id,
                'customer_name' => $validated['name'],
                'customer_email' => $validated['email'],
                'customer_phone' => $validated['phone'],
                'quantity' => $validated['quantity'],
                'total_price' => $total,
            ]);

            $concert->decrement('available_tickets', $validated['quantity']);
            
            DB::commit();
            return response()->json(['ok' => true, 'total' => $total]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Ошибка бронирования'], 500);
        }
    }

    public function apiCancel(Booking $booking)
    {
        if ($booking->status === 'confirmed') {
            DB::transaction(function () use ($booking) {
                $booking->update(['status' => 'cancelled']);
                $booking->concert()->increment('available_tickets', $booking->quantity);
            });
        }
        return response()->json(['ok' => true]);
    }

    public function apiDestroy(Booking $booking)
    {
        $booking->delete();
        return response()->json(['ok' => true]);
    }
}