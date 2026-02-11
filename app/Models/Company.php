<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use BelongsToCenter;
    use HasFactory;

    protected $table = 'companies';

    protected $fillable = [
        'center_id',
        'name',
        'manager_name',
        'phone',
        'manager',
        'is_government',
        'country',
        'created_date',
        'is_active',
    ];

    protected $casts = [
        'center_id'      => 'integer',
        'is_government'  => 'boolean',
        'is_active'      => 'boolean',

        'created_date'   => 'date',

        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    // =========================
    // BelongsTo
    // =========================

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    // =========================
    // HasMany
    // =========================

    // trucks.company_id -> companies.id
    public function trucks(): HasMany
    {
        return $this->hasMany(Truck::class, 'company_id');
    }
}
