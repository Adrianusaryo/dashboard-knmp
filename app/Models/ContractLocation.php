<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContractLocation extends Model
{
    protected $table = 'contract_locations';
    protected $fillable = ['nama_kontrak',  'contracts_id', 'nilai_kontrak', 'total_minggu', 'provinsi', 'kota', 'desa', 'kecamatan', 'latitude', 'longitude'];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'contracts_id');
    }

    public function weekPlan(): HasMany
    {
        return $this->hasMany(WeekPlans::class, 'contract_locations_id');
    }
}
