<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Center extends Model
{
    use HasFactory;

    protected $table = 'centers';

    // حسب ERD: created_at فقط
    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'governorate',
        'admin',
        'is_active',
    ];

    protected $casts = [
        'id'         => 'integer',
        'is_active'  => 'boolean',
        'created_at' => 'datetime',
    ];

    public function loads(): HasMany
    {
        return $this->hasMany(Load::class, 'center_id');
    }

    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class, 'center_id');
    }

    // =========================
    // العلاقات الناقصة حسب الجداول اللي معنا
    // =========================

    // users.center_id -> centers.id (nullable بالحسابات المركزية)
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'center_id');
    }

    // drivers.center_id -> centers.id
    public function drivers(): HasMany
    {
        return $this->hasMany(Driver::class, 'center_id');
    }

    // trucks.center_id -> centers.id
    public function trucks(): HasMany
    {
        return $this->hasMany(Truck::class, 'center_id');
    }

    // companies.center_id -> centers.id
    public function companies(): HasMany
    {
        return $this->hasMany(Company::class, 'center_id');
    }

    // financial_accounts.center_id -> centers.id
    public function financialAccounts(): HasMany
    {
        return $this->hasMany(FinancialAccount::class, 'center_id');
    }

    // queue.center_id -> centers.id
    public function queueItems(): HasMany
    {
        return $this->hasMany(Queue::class, 'center_id');
    }
}
