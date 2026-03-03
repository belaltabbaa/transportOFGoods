<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OvernightTicket extends Model
{
    use HasFactory;

    protected $table = 'overnight_tickets';

    protected $fillable = [
        'truck_id',
        'driver_id',
        'user_id',
        'value',
        'type',
        'is_paid',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'truck_id'   => 'integer',
        'driver_id'  => 'integer',
        'user_id'    => 'integer',
        'value'      => 'integer',
        'type'       => 'integer',
        'is_paid'    => 'boolean',
        'paid_at'    => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function truck(): BelongsTo
    {
        return $this->belongsTo(Truck::class, 'truck_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class, 'type');
    }
}
