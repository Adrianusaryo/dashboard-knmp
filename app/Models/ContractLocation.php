<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContractLocation extends Model
{
    protected $table = 'locations';

    protected $fillable = ['nama_kontrak',  'contracts_id', 'nilai_kontrak', 'total_minggu', 'provinsi', 'kota', 'desa', 'kecamatan', 'latitude', 'longitude'];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'contracts_id');
    }

    public function adendums(): HasMany
    {
        return $this->hasMany(Adendum::class, 'locations_id');
    }

    public function works(): HasMany
    {
        return $this->hasMany(Works::class, 'locations_id');
    }

    public function weekPlan(): HasMany
    {
        return $this->hasMany(WeekPlans::class, 'locations_id');
    }
}
