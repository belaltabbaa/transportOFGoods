<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoadState extends Model
{
    use HasFactory;

    protected $table = 'load_states';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    public function loads(): HasMany
    {
        return $this->hasMany(Load::class, 'state_id');
    }
}
