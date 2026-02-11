<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Violation extends Model
{
    use HasFactory;
    use BelongsToCenter;

    protected $table = 'violations';

    protected $fillable = [
        'truck_id',
        'center_id',
        'driver_id',
        'created_by',
        'ban_start_date',
        'violation_type_id',
        'ban_end_date',
        'state',
    ];

    protected $casts = [
        'truck_id'           => 'integer',
        'center_id'          => 'integer',
        'driver_id'          => 'integer',
        'created_by'         => 'integer',
        'violation_type_id'  => 'integer',
        'state'              => 'integer',

        'ban_start_date'     => 'date',
        'ban_end_date'       => 'date',

        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];

    // =========================
    // BelongsTo relations
    // =========================

    public function truck(): BelongsTo
    {
        return $this->belongsTo(Truck::class, 'truck_id');
    }

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function violationType(): BelongsTo
    {
        return $this->belongsTo(ViolationType::class, 'violation_type_id');
    }

    // violations.state -> violation_states.id
    public function stateRef(): BelongsTo
    {
        return $this->belongsTo(ViolationState::class, 'state');
    }
}
