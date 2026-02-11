<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Truck extends Model
{
    use HasFactory;
    use BelongsToCenter;

    protected $table = 'trucks';

    protected $fillable = [
        'type_id',
        'plate_number',
        'plate_governorate',
        'vin',
        'category',
        'type',
        'color_id',
        'nation',
        'owner_name',
        'manufacture_year',
        'model',
        'license_expiry',
        'is_active',
        'center_id',
        'company_id',
        'maker_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'type_id'          => 'integer',
        'color_id'         => 'integer',
        'manufacture_year' => 'integer',
        'is_active'        => 'boolean',

        'center_id'        => 'integer',
        'company_id'       => 'integer',
        'maker_id'         => 'integer',
        'created_by'       => 'integer',
        'updated_by'       => 'integer',

        'license_expiry'   => 'date',

        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    // =========================
    // BelongsTo (dictionaries/entities)
    // =========================

    // trucks.type_id -> truck_types.id
    public function truckType(): BelongsTo
    {
        return $this->belongsTo(TruckType::class, 'type_id');
    }

    // trucks.color_id -> colors.id
    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class, 'color_id');
    }

    // trucks.center_id -> centers.id
    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    // trucks.company_id -> companies.id
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    // trucks.maker_id -> truck_makers.id
    public function maker(): BelongsTo
    {
        return $this->belongsTo(TruckMaker::class, 'maker_id');
    }

    // trucks.created_by -> users.id
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // trucks.updated_by -> users.id
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // =========================
    // HasMany (operations)
    // =========================

    // point_checks.truck_id -> trucks.id
    public function pointChecks(): HasMany
    {
        return $this->hasMany(PointCheck::class, 'truck_id');
    }

    // working_tickets.truck_id -> trucks.id
    public function workingTickets(): HasMany
    {
        return $this->hasMany(WorkingTicket::class, 'truck_id');
    }

    // loading_tickets.truck_id -> trucks.id
    public function loadingTickets(): HasMany
    {
        return $this->hasMany(LoadingTicket::class, 'truck_id');
    }

    // registration_tickets.truck_id -> trucks.id
    public function registrationTickets(): HasMany
    {
        return $this->hasMany(RegistrationTicket::class, 'truck_id');
    }

    // violations.truck_id -> trucks.id
    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class, 'truck_id');
    }
}
