<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    use BelongsToCenter;

    protected $table = 'users';

    protected $fillable = [
        'center_id',
        'username',
        'password',
        'acc_name',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'id'        => 'integer',
        'center_id' => 'integer',
        'is_active' => 'boolean',

        // Laravel cast: يخزنها hash تلقائيًا عند التعيين
        'password'  => 'hashed',

        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // =========================
    // Center
    // =========================
    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    // =========================
    // Loads (loads.created_by -> users.id)
    // =========================
    public function loads(): HasMany
    {
        return $this->hasMany(Load::class, 'created_by');
    }

    // =========================
    // Drivers (drivers.created_by -> users.id)
    // =========================
    public function drivers(): HasMany
    {
        return $this->hasMany(Driver::class, 'created_by');
    }

    // drivers.updated_by -> users.id (اختياري لكن مفيد)
    public function updatedDrivers(): HasMany
    {
        return $this->hasMany(Driver::class, 'updated_by');
    }

    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class, 'created_by');
    }

    // =========================
    // Trucks (trucks.created_by -> users.id)
    // =========================
    public function trucks(): HasMany
    {
        return $this->hasMany(Truck::class, 'created_by');
    }

    // trucks.updated_by -> users.id (اختياري لكن مفيد)
    public function updatedTrucks(): HasMany
    {
        return $this->hasMany(Truck::class, 'updated_by');
    }

    // =========================
    // Tickets
    // =========================

    // pass_tickets.user_id -> users.id
    public function passTickets(): HasMany
    {
        return $this->hasMany(PassTicket::class, 'user_id');
    }

    // loading_tickets.user_id -> users.id
    public function loadingTickets(): HasMany
    {
        return $this->hasMany(LoadingTicket::class, 'user_id');
    }

    // working_tickets.user_id -> users.id
    public function workingTickets(): HasMany
    {
        return $this->hasMany(WorkingTicket::class, 'user_id');
    }

    // (اسمك الحالي) registration_tickets.user_id -> users.id
    public function registerTickets(): HasMany
    {
        return $this->hasMany(RegistrationTicket::class, 'user_id');
    }

    // alias أوضح بدون كسر الكود الحالي
    public function registrationTickets(): HasMany
    {
        return $this->hasMany(RegistrationTicket::class, 'user_id');
    }

    // =========================
    // Audits
    // =========================
    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class, 'user_id');
    }

    // =========================
    // Point Checks (point_checks.checked_by -> users.id)
    // =========================
    public function pointChecks(): HasMany
    {
        return $this->hasMany(PointCheck::class, 'checked_by');
    }

    // =========================
    // Financial Transactions (financial_transactions.received_by -> users.id)
    // =========================
    public function receivedTransactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class, 'received_by');
    }
}