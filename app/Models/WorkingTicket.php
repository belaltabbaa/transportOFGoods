<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkingTicket extends Model
{
    use HasFactory;

    protected $table = 'working_tickets';

    protected $fillable = [
        'truck_id',
        'driver_id',
        'value',
        'expired_at',
        'is_paid',
        'paid_at',
        'user_id',
        'type',
    ];

    protected $casts = [
        'truck_id'    => 'integer',
        'driver_id'   => 'integer',
        'value'       => 'integer',
        'is_paid'          => 'boolean',

        'paid_at'          => 'datetime',
        'user_id'     => 'integer',
        'type'        => 'integer',

        'expired_at'  => 'date',

        // حسب ERD: created_at نوعه date
        'created_at'  => 'date',
        'updated_at'  => 'datetime',
    ];

    // =========================
    // BelongsTo
    // =========================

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

    // working_tickets.type -> tickets_types.id
    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class, 'type');
    }
}
