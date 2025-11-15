<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'website',
        'external_links',
        'parent_id',
        'property_finder_expiry',
        'latitude',
        'longitude',
        'address',
        'info',
        'settings',
        'zipcode',
    ];

    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(Admin::class);
    }
}
