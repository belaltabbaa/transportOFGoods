<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketType extends Model
{
    use HasFactory;

    protected $table = 'tickets_types';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'char',
        'code',
        'value',
        'is_active',
    ];

    protected $casts = [
        'code'       => 'integer',
        'value'      => 'integer',
        'is_active'  => 'boolean',
        'created_at' => 'datetime',
    ];

    // =========================
    // HasMany relations
    // =========================

    // registration_tickets.type -> tickets_types.id
    public function registrationTickets(): HasMany
    {
        return $this->hasMany(RegistrationTicket::class, 'type');
    }

    // loading_tickets.type -> tickets_types.id
    public function loadingTickets(): HasMany
    {
        return $this->hasMany(LoadingTicket::class, 'type');
    }

    // pass_tickets.type -> tickets_types.id
    public function passTickets(): HasMany
    {
        return $this->hasMany(PassTicket::class, 'type');
    }

    // working_tickets.type -> tickets_types.id
    public function workingTickets(): HasMany
    {
        return $this->hasMany(WorkingTicket::class, 'type');
    }
}
