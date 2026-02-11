<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    use BelongsToCenter;
    use HasFactory;

    protected $table = 'drivers';

    protected $fillable = [
        'center_id',
        'proof_type',
        'proof_num',
        'first_name',
        'last_name',
        'father_name',
        'mother_name',
        'birth_date',
        'birth_place',
        'gender',
        'nationality',
        'phone',
        'address_governorate',
        'address_city',
        'address_district',
        'identity_expiry',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'center_id'       => 'integer',
        'is_active'       => 'boolean',
        'created_by'      => 'integer',
        'updated_by'      => 'integer',

        'birth_date'      => 'date',
        'identity_expiry' => 'date',

        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    // =========================
    // BelongsTo
    // =========================

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // =========================
    // HasMany (operations)
    // =========================

    // point_checks.driver_id -> drivers.id
    public function pointChecks(): HasMany
    {
        return $this->hasMany(PointCheck::class, 'driver_id');
    }

    // working_tickets.driver_id -> drivers.id
    public function workingTickets(): HasMany
    {
        return $this->hasMany(WorkingTicket::class, 'driver_id');
    }

    // loading_tickets.driver_id -> drivers.id
    public function loadingTickets(): HasMany
    {
        return $this->hasMany(LoadingTicket::class, 'driver_id');
    }

    // registration_tickets.driver_id -> drivers.id
    public function registrationTickets(): HasMany
    {
        return $this->hasMany(RegistrationTicket::class, 'driver_id');
    }

    // violations.driver_id -> drivers.id
    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class, 'driver_id');
    }
}
