<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonobankConnection extends Model
{
    protected $fillable = [
        'name',
        'token',
        'owner_name',
        'status',
        'client_snapshot',
        'checked_at',
    ];

    protected function casts(): array
    {
        return [
            'token' => 'encrypted',
            'client_snapshot' => 'array',
            'checked_at' => 'datetime',
        ];
    }

    public function bankAccounts(): HasMany
    {
        return $this->hasMany(BankAccount::class);
    }

    public function clients(): HasMany
    {
        return $this->hasMany(MonobankClient::class);
    }
}
