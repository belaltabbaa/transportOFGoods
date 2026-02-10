<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QueueStyle extends Model
{
    use HasFactory;

    protected $table = 'queue_styles';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    // queue.queue_style_id -> queue_styles.id
    public function queueItems(): HasMany
    {
        return $this->hasMany(Queue::class, 'queue_style_id');
    }
}
