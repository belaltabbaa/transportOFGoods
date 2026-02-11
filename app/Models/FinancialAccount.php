<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancialAccount extends Model
{
    use BelongsToCenter;
    use HasFactory;

    protected $table = 'financial_accounts';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'account_name',
        'account_type',
        'balance',
        'center_id',
    ];

    protected $casts = [
        'balance'    => 'integer',
        'center_id'  => 'integer',
        'created_at' => 'datetime',
    ];

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    // financial_transactions.financial_account_id -> financial_accounts.id
    public function transactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class, 'financial_account_id');
    }
}
