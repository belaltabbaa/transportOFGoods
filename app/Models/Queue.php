<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    use HasFactory;
    use BelongsToCenter;

    protected $table = 'queue';

    protected $fillable = [
        'truck_id',
        'center_id',
        'regticket_id',
        'queue_index',
        'queue_style_id',
        'state',
    ];

    protected $casts = [
        'truck_id'       => 'integer',
        'center_id'      => 'integer',
        'regticket_id'   => 'integer',
        'queue_index'    => 'integer',
        'queue_style_id' => 'integer',
        'state'          => 'integer',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    // =========================
    // BelongsTo
    // =========================

    public function truck(): BelongsTo
    {
        return $this->belongsTo(Truck::class, 'truck_id');
    }

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    public function registrationTicket(): BelongsTo
    {
        return $this->belongsTo(RegistrationTicket::class, 'regticket_id');
    }

    public function style(): BelongsTo
    {
        return $this->belongsTo(QueueStyle::class, 'queue_style_id');
    }

    // queue.state -> queue_states.id
    public function stateRef(): BelongsTo
    {
        return $this->belongsTo(QueueState::class, 'state');
    }
}
