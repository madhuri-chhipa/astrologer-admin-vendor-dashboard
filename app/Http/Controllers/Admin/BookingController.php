<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Astrologer;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'astrologer'])->latest()->paginate(10);
        return view('bookings.list', compact('bookings'));
    }

    public function create()
    {
        $users = User::where('status', '1')->get(); // assuming users table
        $astrologers = Astrologer::where('status', '1')->get(); // or use astrologers table
        return view('bookings.create', compact('users', 'astrologers'));
    }

    // AJAX endpoint to get astrologer's available slots
    // public function getAvailableSlots(Request $request)
    // {
    //     $request->validate([
    //         'astrologer_id' => 'required|exists:astrologers,id',
    //         'date' => 'required|date',
    //     ]);

    //     $astrologerId = $request->astrologer_id;
    //     $date = $request->date;

    //     // Define your working hours (example: 9 AM - 9 PM)
    //     $workingHours = [
    //         'start' => '09:00',
    //         'end' => '21:00',
    //     ];

    //     // Get booked slots for that astrologer on that date
    //     $bookings = Booking::where('astrologer_id', $astrologerId)
    //         ->whereDate('date', $date)
    //         ->whereIn('booking_status', ['pending', 'confirmed'])
    //         ->get(['start_time', 'end_time']);
    //     $bookedSlots = [];
    //     foreach ($bookings as $booking) {
    //         $bookedSlots[] = [
    //             'start_time' => $booking->start_time,
    //             'end_time' => $booking->end_time,
    //         ];
    //     }
    //     return response()->json([
    //         'working_hours' => $workingHours,
    //         'booked_slots' => $bookedSlots,
    //     ]);
    // }
    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'astrologer_id' => 'required|exists:astrologers,id',
            'date' => 'required|date',
        ]);

        $astrologerId = $request->astrologer_id;
        $date = $request->date;

        $workingHours = [
            'start' => '09:00',
            'end' => '21:00',
        ];

        $bookings = Booking::where('astrologer_id', $astrologerId)
            ->whereDate('date', $date)
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->get(['start_time', 'end_time']);

        // ✅ Fix here: format times properly before sending to JS
        $bookedSlots = $bookings->map(function ($b) {
            return [
                'start_time' => \Carbon\Carbon::parse($b->start_time)->format('H:i:s'),
                'end_time'   => \Carbon\Carbon::parse($b->end_time)->format('H:i:s'),
            ];
        });

        return response()->json([
            'working_hours' => $workingHours,
            'booked_slots' => $bookedSlots,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'astrologer_id' => 'required|exists:astrologers,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'amount' => 'required|numeric|min:0',
            'final_amount' => 'required|numeric|min:0',
            'payment_status' => 'in:pending,paid,failed,refunded',
            'booking_status' => 'in:pending,confirmed,completed,cancelled,rescheduled,no_show',
        ]);

        // Check overlapping booking for astrologer
        $isBooked = Booking::where('astrologer_id', $request->astrologer_id)
            ->whereDate('date', $request->date)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->exists();

        if ($isBooked) {
            return back()->withErrors(['error' => 'Astrologer is already booked for this time. Choose another slot.'])->withInput();
        }
        $booking = new Booking();
        $booking->user_id = $request->user_id;
        $booking->astrologer_id = $request->astrologer_id;
        $booking->date = $request->date;
        $booking->start_time = $request->start_time;
        $booking->end_time = $request->end_time;
        $booking->duration_minutes = $request->duration_minutes ?? null;
        $booking->amount = $request->amount;
        $booking->discount = $request->discount ?? 0;
        $booking->final_amount = $request->final_amount;
        $booking->payment_id = 'PAY' . strtoupper(uniqid());
        $booking->payment_status = $request->payment_status ?? 'pending';
        $booking->booking_status = $request->booking_status ?? 'pending';
        $booking->save();
        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $users = User::where('status', '1')->get(); // assuming users table
        $astrologers = Astrologer::where('status', '1')->get(); // or use astrologers table
        return view('bookings.edit', compact('booking', 'users', 'astrologers'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'astrologer_id' => 'required|exists:astrologers,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'amount' => 'required|numeric|min:0',
            'final_amount' => 'required|numeric|min:0',
        ]);

        $booking->update($request->all());

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
