<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketType extends Model
{
    use HasFactory;

    protected $table = 'tickets_types';

    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'char',
        'code',
        'value',
        'desc',
        'min_weight',
        'max_weight',
        'is_private',
        'is_active',
    ];

    protected $casts = [
        'code'       => 'integer',
        'value'      => 'integer',
        'min_weight' => 'integer',
        'max_weight' => 'integer',
        'is_private' => 'boolean',
        'is_active'  => 'boolean',
        'created_at' => 'datetime',
    ];

    public function registrationTickets(): HasMany
    {
        return $this->hasMany(RegistrationTicket::class, 'type');
    }

    public function loadingTickets(): HasMany
    {
        return $this->hasMany(LoadingTicket::class, 'type');
    }

    public function passTickets(): HasMany
    {
        return $this->hasMany(PassTicket::class, 'type');
    }

    public function workingTickets(): HasMany
    {
        return $this->hasMany(WorkingTicket::class, 'type');
    }
}
