<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankAccount extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_fop' => 'boolean', 'is_active' => 'boolean'];
    }

    public function connection(): BelongsTo
    {
        return $this->belongsTo(MonobankConnection::class, 'monobank_connection_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(MonobankClient::class, 'monobank_client_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
