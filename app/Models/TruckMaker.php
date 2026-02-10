<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TruckMaker extends Model
{
    use HasFactory;

    protected $table = 'truck_makers';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    // trucks.maker_id -> truck_makers.id
    public function trucks(): HasMany
    {
        return $this->hasMany(Truck::class, 'maker_id');
    }
}
