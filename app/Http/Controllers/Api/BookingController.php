<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Astrologer;
use App\Models\PaymentGateway;
use Carbon\Carbon;

class BookingController extends Controller
{
    // ✅ GET Available Slots
    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'astrologer_id' => 'required|exists:astrologers,id',
            'date' => 'required|date',
        ]);

        $astrologer = Astrologer::find($request->astrologer_id);

        // Default working hours (same as Blade)
        $workingHours = [
            'start' => '00:00',
            'end'   => '23:59',
        ];


        // Fetch booked slots from DB
        $rawSlots = Booking::where('astrologer_id', $request->astrologer_id)
            ->whereDate('date', $request->date)
            ->pluck('slots');

        $bookedSlots = [];

        foreach ($rawSlots as $slotJson) {
            $decoded = json_decode($slotJson, true);
            if (is_array($decoded)) {
                foreach ($decoded as $s) {
                    $bookedSlots[] = [
                        'start' => $s['start'],
                        'end'   => $s['end'],
                    ];
                }
            }
        }

        return response()->json([
            'status' => true,
            'rate_per_minute' => $astrologer->amount ?? 20,
            'working_hours' => $workingHours,
            'booked_slots' => $bookedSlots
        ]);
    }

    // ✅ POST Store Booking
    public function store(Request $request)
    {
        $slots = is_string($request->slots) ? json_decode($request->slots, true) : $request->slots;

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'astrologer_id' => 'required|exists:astrologers,id',
            'date' => 'required|date',
            'slots' => 'required',
            'amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|exists:payment_gateways,id',
        ]);

        $paymentMethod = PaymentGateway::where('id', $request->payment_method)
            ->where('status', 1) // only active PGs allowed
            ->first();

        // If no valid payment gateway found → set to COD
        if (!$paymentMethod) {
            $paymentMethod = PaymentGateway::where('slug', 'cod')->first();
        }

        if (!is_array($slots) || empty($slots)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid slot data.'
            ], 422);
        }
        // Total Duration
        $totalDuration = 0;

        foreach ($slots as $slot) {
            $start = \Carbon\Carbon::createFromFormat('H:i', $slot['start']);
            $end = \Carbon\Carbon::createFromFormat('H:i', $slot['end']);
            $totalDuration += $start->diffInMinutes($end);
        }

        // Overlapping Slot Check
        foreach ($slots as $slot) {
            $isBooked = Booking::where('astrologer_id', $request->astrologer_id)
                ->whereDate('date', $request->date)
                ->whereIn('booking_status', ['pending', 'confirmed'])
                ->whereJsonContains('slots', [
                    ['start' => $slot['start'], 'end' => $slot['end']]
                ])
                ->exists();

            if ($isBooked) {
                return response()->json([
                    'status' => false,
                    'message' => 'One or more selected slots are already booked.'
                ], 422);
            }
        }
        // Save Booking
        $booking = Booking::create([
            'user_id' => $request->user_id,
            'astrologer_id' => $request->astrologer_id,
            'date' => $request->date,
            'slots' => json_encode($slots),
            'duration_minutes' => $totalDuration,
            'amount' => $request->amount,
            'discount' => $request->discount ?? 0,
            'final_amount' => $request->total_amount,
            'payment_id' => 'PAY' . strtoupper(uniqid()),
            'payment_status' => 'pending',
            'booking_status' => 'pending',
            'payment_method' => $request->payment_method,
        ]);
        
        switch ($paymentMethod->slug) {
            case 'cod':
                // No redirect - mark as unpaid, pending confirmation
                return response()->json([
                    'status' => true,
                    'message' => 'Booking placed using Cash on Delivery.',
                    'data' => $booking
                ]);
            case 'razorpay':
                return $this->processRazorpay($booking, $paymentMethod);

            case 'paytm':
                return $this->processPaytm($booking, $paymentMethod);

            case 'phonepe':
                return $this->processPhonePe($booking, $paymentMethod);

            case 'gpay':
            case 'upi':
                return $this->processUPIPayment($booking, $paymentMethod);

            case 'stripe':
                return $this->processStripePayment($booking, $paymentMethod);

                // Add more gateways here...

            default:
                return response()->json([
                    'status' => false,
                    'message' => "Unsupported payment gateway selected.",
                ], 400);
        }
    }
}
