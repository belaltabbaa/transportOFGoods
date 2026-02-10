<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationTicket extends Model
{
    use HasFactory;

    protected $table = 'registration_tickets';

    protected $fillable = [
        'truck_id',
        'driver_id',
        'user_id',
        'value',
        'stay_overnight',
        'is_fixed',
        'fixed_days_count',
        'is_paid',
        'paid_at',
        'type',
        'state',
    ];

    protected $casts = [
        'truck_id'         => 'integer',
        'driver_id'        => 'integer',
        'user_id'          => 'integer',
        'value'            => 'integer',

        'stay_overnight'   => 'boolean',
        'is_fixed'         => 'boolean',
        'fixed_days_count' => 'integer',
        'is_paid'          => 'boolean',

        'paid_at'          => 'datetime',

        'type'             => 'integer',
        'state'            => 'integer',

        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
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

    // registration_tickets.type -> tickets_types.id
    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class, 'type');
    }

    // registration_tickets.state -> ticket_states.id
    public function ticketState(): BelongsTo
    {
        return $this->belongsTo(TicketState::class, 'state');
    }
}
