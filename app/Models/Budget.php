<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Budget extends Model
{
    protected $fillable = [
        'starting_date',
        'ending_date',
        'total_amount',
    ];

    public function spendings(): HasMany
    {
        return $this->hasMany(Spending::class);
    }
}
