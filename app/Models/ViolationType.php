<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ViolationType extends Model
{
    use HasFactory;

    protected $table = 'violation_types';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'category',
        'description',
        'fine_value',
    ];

    protected $casts = [
        'id'         => 'integer',
        'fine_value' => 'integer',
        'created_at' => 'datetime',
    ];

    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class, 'violation_type_id');
    }
}
