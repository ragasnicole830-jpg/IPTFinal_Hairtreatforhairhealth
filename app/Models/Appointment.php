<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 'service_id', 'appointment_date', 
        'status', 'price', 'notes', 'stylist_name',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
        'price' => 'decimal:2',
    ];

    protected $appends = ['status_badge'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'confirmed' => 'info',
            'in_progress' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
        ];

        return $badges[$this->status] ?? 'secondary';
    }

    public function getFormattedDateAttribute()
    {
        return $this->appointment_date->format('F d, Y g:i A');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>', now())
                     ->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function scopeForDateRange($query, $start, $end)
    {
        return $query->whereBetween('appointment_date', [$start, $end]);
    }
}