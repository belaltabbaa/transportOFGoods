<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoadingTicket extends Model
{
    use HasFactory;

    protected $table = 'loading_tickets';

    protected $fillable = [
        'load_id',
        'truck_id',
        'driver_id',
        'user_id',
        'value',
        'is_paid',
        'paid_at',
        'regticket_id',
        'type',
        'state',
    ];

    protected $casts = [
        'load_id'      => 'integer',
        'truck_id'     => 'integer',
        'driver_id'    => 'integer',
        'user_id'      => 'integer',
        'value'        => 'integer',
        'is_paid'          => 'boolean',

        'paid_at'          => 'datetime',
        'regticket_id' => 'integer',
        'type'         => 'integer',
        'state'        => 'integer',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    // =========================
    // Core relations
    // =========================

    public function loads(): BelongsTo
    {
        return $this->belongsTo(Load::class, 'load_id');
    }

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

    // =========================
    // Dictionaries
    // =========================

    // loading_tickets.type -> tickets_types.id
    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class, 'type');
    }

    // loading_tickets.state -> tickets_states.id
    public function ticketState(): BelongsTo
    {
        return $this->belongsTo(TicketState::class, 'state');
    }

    // =========================
    // Registration Ticket (regticket_id -> registration_tickets.id)
    // =========================

    public function registrationTicket(): BelongsTo
    {
        return $this->belongsTo(RegistrationTicket::class, 'regticket_id');
    }

    // =========================
    // Pass Tickets (pass_tickets.loadticket_id -> loading_tickets.id)
    // =========================

    public function passTickets(): HasMany
    {
        return $this->hasMany(PassTicket::class, 'loadticket_id');
    }
}
