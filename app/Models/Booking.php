<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];

    /**
     * Table name (optional if it matches plural form)
     */
    protected $table = 'bookings';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'astrologer_id',
        'date',
        'slots',
        'duration_minutes',
        'amount',
        'discount',
        'final_amount',
        'payment_id',
        'payment_status',
        'payment_method',
        'booking_status',
        'cancelled_by',
        'cancel_reason',
        'refund_status',
        'refund_amount',
    ];

    /**
     * Casts for automatic data type handling
     */
    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
    ];

    /**
     * Relationship: Booking belongs to a user (customer)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship: Booking belongs to an astrologer
     */
    public function astrologer()
    {
        return $this->belongsTo(User::class, 'astrologer_id');
        // If astrologers are in a separate table, use:
        // return $this->belongsTo(Astrologer::class, 'astrologer_id');
    }

    /**
     * Accessor: Get total duration in hours (optional helper)
     */
    public function getDurationInHoursAttribute()
    {
        return $this->duration_minutes ? round($this->duration_minutes / 60, 2) : null;
    }

    /**
     * Accessor: Full display status with color (for UI badges)
     */
    public function getStatusBadgeAttribute()
    {
        return match ($this->booking_status) {
            'confirmed' => '<span class="badge bg-success">Confirmed</span>',
            'completed' => '<span class="badge bg-primary">Completed</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
            'rescheduled' => '<span class="badge bg-warning text-dark">Rescheduled</span>',
            'no_show' => '<span class="badge bg-secondary">No Show</span>',
            default => '<span class="badge bg-info">Pending</span>',
        };
    }
}
