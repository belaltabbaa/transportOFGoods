<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TruckType extends Model
{
    use HasFactory;

    protected $table = 'truck_types';

    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'description',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    // loads.required_truck_type -> truck_types.id
    public function loads(): HasMany
    {
        return $this->hasMany(Load::class, 'required_truck_type');
    }

    // trucks.truck_type_id -> truck_types.id
    public function trucks(): HasMany
    {
        return $this->hasMany(Truck::class, 'type_id');
    }
}
