<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Astrologer;
use App\Models\Booking;
use App\Models\PaymentGateway;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'astrologer'])->latest()->paginate(10);
        return view('bookings.list', compact('bookings'));
    }

    public function getBookingsData(Request $request)
    {
        $query = Booking::with(['user','astrologer'])
            ->when($request->customer, function ($q, $v) {
                $q->whereHas('user', function ($q) use ($v) {
                    $q->where('name','like',"%$v%")
                    ->orWhere('email','like',"%$v%");
                });
            })
            ->when($request->astrologer, function ($q, $v) {
                $q->whereHas('astrologer', function ($q) use ($v) {
                    $q->where('name','like',"%$v%");
                });
            })
            ->when($request->payment_status, fn($q,$v) =>
                $q->where('payment_status',$v)
            )
            ->when($request->booking_status, fn($q,$v) =>
                $q->where('booking_status',$v)
            )
            ->when($request->from_date, fn($q,$v) =>
                $q->whereDate('date','>=',$v)
            )
            ->when($request->to_date, fn($q,$v) =>
                $q->whereDate('date','<=',$v)
            );

        return DataTables::of($query)
            ->addIndexColumn()

            ->addColumn('customer', fn($b) =>
                optional($b->user)->name ?? '-'
            )

            ->addColumn('astrologer', fn($b) =>
                optional($b->astrologer)->name ?? '-'
            )

            ->editColumn('final_amount', fn($b) =>
                '₹'.$b->final_amount
            )

            ->editColumn('date', fn($b) =>
                \Carbon\Carbon::parse($b->date)->format('d/m/Y')
            )

            ->editColumn('payment_status', function ($b) {
                return match ($b->payment_status) {
                    'paid' => '<span class="badge bg-success">Paid</span>',
                    'failed' => '<span class="badge bg-danger">Failed</span>',
                    default => '<span class="badge bg-warning">Pending</span>',
                };
            })

            ->editColumn('booking_status', function ($b) {
                return match ($b->booking_status) {
                    'confirmed' => '<span class="badge bg-success">Confirmed</span>',
                    'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
                    default => '<span class="badge bg-secondary">Pending</span>',
                };
            })

            ->addColumn('actions', fn($b) =>
                '<a href="'.route('bookings.list',$b->id).'" class="text-primary">
                    <i class="fa fa-eye"></i>
                </a>
                <a href="javascript:void(0)" 
                    class="text-danger delete-category"
                    data-id="'.$b->id.'">
                        <i class="fa fa-trash"></i>
                </a>'
            )

            ->rawColumns(['payment_status','booking_status','actions'])
            ->toJson();
    }

    public function create()
    {
        $users = User::where('status', '1')->get(); // assuming users table
        $astrologers = Astrologer::where('status', '1')->get(); // or use astrologers table
        $gateways = PaymentGateway::where('status', 1)
            ->select('id', 'name', 'slug', 'provider', 'mode')
            ->orderBy('name', 'asc')
            ->get();
        return view('bookings.create', compact('users', 'astrologers', 'gateways'));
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
        $editingBookingId = $request->booking_id ?? null; // <-- For edit mode

        $astrologer = Astrologer::findOrFail($astrologerId);

        // Define working hours as full 24 hours
        $workingHours = [
            'start' => '00:00',
            'end'   => '23:59',
        ];

        // Fetch booked slots, excluding current booking (if editing)
        $bookings = Booking::where('astrologer_id', $astrologerId)
            ->whereDate('date', $date)
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->when($editingBookingId, fn($q) => $q->where('id', '!=', $editingBookingId))
            ->pluck('slots')
            ->toArray();

        // Decode and flatten booked slots
        $bookedSlots = collect($bookings)
            ->map(fn($slots) => json_decode($slots, true))
            ->flatten()
            ->filter()
            ->values()
            ->toArray();

        // Generate all 30-min slots
        $allSlots = [];
        $startTime = \Carbon\Carbon::createFromFormat('H:i', $workingHours['start']);
        $endTime = \Carbon\Carbon::createFromFormat('H:i', $workingHours['end']);

        while ($startTime->lt($endTime)) {
            $slotStart = $startTime->format('H:i');
            $slotEnd = $startTime->copy()->addMinutes(30)->format('H:i');
            $allSlots[] = "$slotStart - $slotEnd";
            $startTime->addMinutes(30);
        }

        // Difference
        $availableSlots = array_values(array_diff($allSlots, $bookedSlots));

        // ✅ Add current booking’s selected slots if editing
        $selectedSlots = [];
        if ($editingBookingId) {
            $selectedSlots = json_decode(Booking::find($editingBookingId)?->slots ?? '[]', true);
        }

        return response()->json([
            'working_hours' => $workingHours,
            'booked_slots' => $bookedSlots,
            'available_slots' => $availableSlots,
            'selected_slots' => $selectedSlots,
            'rate_per_minute' => $astrologer->amount,
        ]);
    }

    public function store(Request $request)
    {
        $slots = is_string($request->slots) ? json_decode($request->slots, true) : $request->slots;

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'astrologer_id' => 'required|exists:astrologers,id',
            'date' => 'required|date',
            'slots' => 'required',
            'original_amount' => 'required|numeric|min:0',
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
            return back()->withErrors(['slots' => 'Invalid slot data.'])->withInput();
        }

        $totalDuration = 0;

        foreach ($slots as $slot) {
            $start = \Carbon\Carbon::createFromFormat('H:i', $slot['start']);
            $end = \Carbon\Carbon::createFromFormat('H:i', $slot['end']);
            $totalDuration += $start->diffInMinutes($end);
        }

        // Check overlapping for each slot
        foreach ($slots as $slot) {
            $isBooked = Booking::where('astrologer_id', $request->astrologer_id)
                ->whereDate('date', $request->date)
                ->whereIn('booking_status', ['pending', 'confirmed'])
                ->whereJsonContains('slots', [['start' => $slot['start'], 'end' => $slot['end']]])
                ->exists();

            if ($isBooked) {
                return back()->withErrors(['error' => 'One or more selected slots are already booked.'])->withInput();
            }
        }

        // Save booking
        $booking = new Booking();
        $booking->user_id = $request->user_id;
        $booking->astrologer_id = $request->astrologer_id;
        $booking->date = $request->date;
        $booking->slots = json_encode(array_map(fn($slot) => [
            'start' => $slot['start'],
            'end' => $slot['end'],
        ], $slots)); // <-- keeps start first, then end
        $booking->duration_minutes = $totalDuration;
        $booking->amount = $request->original_amount;
        $booking->discount = $request->discount ?? 0;
        $booking->final_amount = $request->total_amount;
        $booking->payment_id = 'PAY' . strtoupper(uniqid());
        $booking->payment_status = $request->payment_status ?? 'pending';
        $booking->booking_status = $request->booking_status ?? 'pending';
        $booking->payment_method = $request->payment_method;
        $booking->save();

        switch ($paymentMethod->slug) {
            case 'cod':
                // No redirect - mark as unpaid, pending confirmation
                // return response()->json([
                //     'status' => true,
                //     'message' => 'Booking placed using Cash on Delivery.',
                //     'data' => $booking
                // ]);
                return redirect()->route('bookings.list')->with('success', 'Booking created successfully.');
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

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $users = User::where('status', '1')->get(); // assuming users table
        $astrologers = Astrologer::where('status', '1')->get(); // or use astrologers table
        $gateways = PaymentGateway::where('status', 1)
            ->select('id', 'name', 'slug', 'provider', 'mode')
            ->orderBy('name', 'asc')
            ->get();
        return view('bookings.edit', compact('booking', 'users', 'astrologers', 'gateways'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        // Decode JSON if necessary
        $slots = is_string($request->slots) ? json_decode($request->slots, true) : $request->slots;
        if (!is_array($slots) || empty($slots)) {
            return back()->withErrors(['slots' => 'Invalid slot data.'])->withInput();
        }
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'astrologer_id' => 'required|exists:astrologers,id',
            'date' => 'required|date',
            'slots' => 'required|min:1',
            'slots.*.start' => 'required|string',
            'slots.*.end' => 'required|string',
            'original_amount' => 'required|numeric|min:0',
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

        $totalDuration = 0;
        foreach ($slots as $slot) {
            $start = \Carbon\Carbon::createFromFormat('H:i', $slot['start']);
            $end = \Carbon\Carbon::createFromFormat('H:i', $slot['end']);
            $totalDuration += $start->diffInMinutes($end);
        }
        // Check overlapping excluding current booking
        foreach ($slots as $slot) {
            $isBooked = Booking::where('astrologer_id', $request->astrologer_id)
                ->whereDate('date', $request->date)
                ->where('id', '!=', $id)
                ->whereIn('booking_status', ['pending', 'confirmed'])
                ->whereJsonContains('slots', [['start' => $slot['start'], 'end' => $slot['end']]])
                ->exists();

            if ($isBooked) {
                return back()->withErrors(['error' => 'One or more selected slots are already booked.'])->withInput();
            }
        }
        // Update booking
        $booking->update([
            'user_id' => $request->user_id,
            'astrologer_id' => $request->astrologer_id,
            'date' => $request->date,
            'slots' => json_encode(array_map(fn($slot) => [
                'start' => $slot['start'],
                'end' => $slot['end'],
            ], $slots)),
            'duration_minutes' => $totalDuration,
            'amount' => $request->original_amount,
            'discount' => $request->discount ?? 0,
            'final_amount' => $request->total_amount,
            'payment_method' => $request->payment_method,
        ]);
        switch ($paymentMethod->slug) {
            case 'cod':
                // No redirect - mark as unpaid, pending confirmation
                // return response()->json([
                //     'status' => true,
                //     'message' => 'Booking placed using Cash on Delivery.',
                //     'data' => $booking
                // ]);
                return redirect()->route('bookings.list')->with('success', 'Booking updated successfully.');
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

    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();
        return response()->json([
            'status' => true,
            'message' => 'Booking deleted successfully'
        ]);
    }
}
