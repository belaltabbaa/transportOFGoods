<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QueueState extends Model
{
    use HasFactory;

    protected $table = 'queue_states';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
    ];

    // queue.state -> queue_states.id
    public function queueItems(): HasMany
    {
        return $this->hasMany(Queue::class, 'state');
    }
}
