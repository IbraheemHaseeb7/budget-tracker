<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AdminClient extends Pivot
{
    public $incrementing = true;

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
