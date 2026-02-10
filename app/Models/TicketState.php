<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketState extends Model
{
    use HasFactory;

    protected $table = 'ticket_states';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'description',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    // registration_tickets.state -> ticket_states.id
    public function registrationTickets(): HasMany
    {
        return $this->hasMany(RegistrationTicket::class, 'state');
    }

    // loading_tickets.state -> ticket_states.id
    public function loadingTickets(): HasMany
    {
        return $this->hasMany(LoadingTicket::class, 'state');
    }

    // pass_tickets.state -> ticket_states.id
    public function passTickets(): HasMany
    {
        return $this->hasMany(PassTicket::class, 'state');
    }
}
