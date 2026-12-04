<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonobankClient extends Model
{
    public const ROLE_OWNER = 'owner';

    public const ROLE_MANAGED = 'managed';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'raw_data' => 'array',
        ];
    }

    public function connection(): BelongsTo
    {
        return $this->belongsTo(MonobankConnection::class, 'monobank_connection_id');
    }

    public function bankAccounts(): HasMany
    {
        return $this->hasMany(BankAccount::class);
    }
}
