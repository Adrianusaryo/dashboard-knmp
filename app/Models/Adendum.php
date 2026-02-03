<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Adendum extends Model
{
    protected $table = 'adendums';

    protected $fillable = ['locations_id', 'nomor_adendum', 'nilai_kontrak_adendum', 'total_minggu'];

    public function location(): BelongsTo
    {
        return $this->belongsTo(ContractLocation::class, 'locations_id');
    }

    public function works(): HasMany
    {
        return $this->hasMany(Works::class, 'adendums_id');
    }
}
