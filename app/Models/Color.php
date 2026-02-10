<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Color extends Model
{
    use HasFactory;

    protected $table = 'colors';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'code',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    // trucks.color_id -> colors.id
    public function trucks(): HasMany
    {
        return $this->hasMany(Truck::class, 'color_id');
    }
}
