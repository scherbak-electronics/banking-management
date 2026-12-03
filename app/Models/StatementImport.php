<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatementImport extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['date_from' => 'date', 'date_to' => 'date', 'completed_at' => 'datetime'];
    }
}
