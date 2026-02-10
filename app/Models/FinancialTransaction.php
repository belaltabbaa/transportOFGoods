<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialTransaction extends Model
{
    use HasFactory;

    protected $table = 'financial_transactions';

    // حسب المايغريشن: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'received_by',
        'transaction_number',
        'ticket_source',
        'ticket_id',
        'ticket_type_id',
        'financial_account_id',
        'amount',
        'payment_method',
        'receipt_printed',
        'receipt_number',
        'notes',
    ];

    protected $casts = [
        'received_by'          => 'integer',
        'ticket_id'            => 'integer',
        'ticket_type_id'       => 'integer',
        'financial_account_id' => 'integer',
        'amount'               => 'integer',
        'receipt_printed'      => 'boolean',
        'created_at'           => 'datetime',
    ];

    // =========================
    // BelongsTo (FKs)
    // =========================

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function financialAccount(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'financial_account_id');
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class, 'ticket_type_id');
    }

    // =========================
    // Ticket Resolver (ticket_id يعتمد على ticket_source)
    // =========================

    /**
     * يرجع كائن التذكرة المرتبطة حسب ticket_source.
     * ملاحظة: هاي ليست علاقة FK مباشرة (لا يوجد foreign key على ticket_id).
     */
    public function getTicketAttribute(): Model|null
    {
        if (!$this->ticket_id || !$this->ticket_source) {
            return null;
        }

        return match ($this->ticket_source) {
            'registration' => RegistrationTicket::query()->find($this->ticket_id),
            'loading'      => LoadingTicket::query()->find($this->ticket_id),
            'pass'         => PassTicket::query()->find($this->ticket_id),
            'working'      => WorkingTicket::query()->find($this->ticket_id),
            default        => null,
        };
    }
}
