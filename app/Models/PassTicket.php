<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassTicket extends Model
{
    use HasFactory;

    protected $table = 'pass_tickets';

    protected $fillable = [
        'user_id',
        'loadticket_id',
        'value',
        'third_country_approval',
        'is_paid',
        'paid_at',
        'type',
        'state',
    ];

    protected $casts = [
        'user_id'               => 'integer',
        'loadticket_id'         => 'integer',
        'value'                 => 'integer',
        'third_country_approval'=> 'boolean',
        'is_paid'          => 'boolean',

        'paid_at'          => 'datetime',
        'type'                  => 'integer',
        'state'                 => 'integer',
        'created_at'            => 'datetime',
        'updated_at'            => 'datetime',
    ];

    // =========================
    // BelongsTo
    // =========================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function loadingTicket(): BelongsTo
    {
        return $this->belongsTo(LoadingTicket::class, 'loadticket_id');
    }

    // pass_tickets.type -> tickets_types.id
    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class, 'type');
    }

    // pass_tickets.state -> tickets_states.id
    public function ticketState(): BelongsTo
    {
        return $this->belongsTo(TicketState::class, 'state');
    }
}
