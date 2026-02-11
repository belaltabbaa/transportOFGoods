<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Load extends Model
{
    use HasFactory;
    use BelongsToCenter;

    protected $table = 'loads';

    protected $fillable = [
        'goods_id',
        'pattern',
        'load_place',
        'unload_place',
        'sender',
        'receiver',
        'required_truck_count',
        'state_id',
        'required_truck_type',
        'center_id',
        'created_by',
    ];

    protected $casts = [
        'required_truck_count' => 'integer',
        'goods_id'             => 'integer',
        'sender'               => 'integer',
        'receiver'             => 'integer',
        'state_id'             => 'integer',
        'required_truck_type'  => 'integer',
        'center_id'            => 'integer',
        'created_by'           => 'integer',
        'created_at'           => 'datetime',
        'updated_at'           => 'datetime',
    ];

    // =========================
    // belongsTo (dictionaries/entities)
    // =========================

    public function goodsType(): BelongsTo
    {
        return $this->belongsTo(GoodsType::class, 'goods_id');
    }

    // مرسل (FK = sender -> dests.id)
    public function senderDest(): BelongsTo
    {
        return $this->belongsTo(Dest::class, 'sender');
    }

    // مستقبل (FK = receiver -> dests.id)
    public function receiverDest(): BelongsTo
    {
        return $this->belongsTo(Dest::class, 'receiver');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(LoadState::class, 'state_id');
    }

    public function requiredTruckType(): BelongsTo
    {
        return $this->belongsTo(TruckType::class, 'required_truck_type');
    }

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // =========================
    // hasMany (tickets)
    // =========================

    public function loadingTickets(): HasMany
    {
        return $this->hasMany(LoadingTicket::class, 'load_id');
    }
}
