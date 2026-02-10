<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GoodsType extends Model
{
    use HasFactory;

    protected $table = 'goods_types';

    protected $fillable = [
        'code',
        'name',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    public function loads(): HasMany
    {
        return $this->hasMany(Load::class, 'goods_id');
    }
}
