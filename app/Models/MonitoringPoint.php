<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonitoringPoint extends Model
{
    use HasFactory;

    protected $table = 'monitoring_points';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'governorate',
        'location',
        'is_active',
    ];

    protected $casts = [
        'id'         => 'integer',
        'is_active'  => 'boolean',
        'created_at' => 'datetime',
    ];

    public function pointChecks(): HasMany
    {
        return $this->hasMany(PointCheck::class, 'point_id');
    }
}
