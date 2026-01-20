<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    protected $table = 'provider';
    protected $fillable = [
        'name',
    ];

    public function locations(): HasMany
    {
        return $this->hasMany(ContractLocation::class, 'provider_id');
    }
}
