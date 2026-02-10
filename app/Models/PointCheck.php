<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointCheck extends Model
{
    use HasFactory;

    protected $table = 'point_checks';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'point_id',
        'truck_id',
        'check_time',
        'driver_id',
        'checked_by',
    ];

    protected $casts = [
        'point_id'    => 'integer',
        'truck_id'    => 'integer',
        'driver_id'   => 'integer',
        'checked_by'  => 'integer',

        'check_time'  => 'datetime',
        'created_at'  => 'datetime',
    ];

    // =========================
    // BelongsTo
    // =========================

    public function point(): BelongsTo
    {
        return $this->belongsTo(MonitoringPoint::class, 'point_id');
    }

    public function truck(): BelongsTo
    {
        return $this->belongsTo(Truck::class, 'truck_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function checkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
