<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dest extends Model
{
    use HasFactory;

    protected $table = 'dests';

    // عندنا created_at فقط (حسب ERD)
    const UPDATED_AT = null;

    protected $fillable = [
        'type',
        'name',
        'phone',
        'address',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    // =========================
    // Loads (one-to-many) via sender/receiver
    // =========================

    public function sentLoads(): HasMany
    {
        return $this->hasMany(Load::class, 'sender');
    }

    public function receivedLoads(): HasMany
    {
        return $this->hasMany(Load::class, 'receiver');
    }
}
