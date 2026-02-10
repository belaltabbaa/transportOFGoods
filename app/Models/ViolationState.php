<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ViolationState extends Model
{
    use HasFactory;

    protected $table = 'violation_states';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    // violations.state -> violation_states.id
    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class, 'state');
    }
}
