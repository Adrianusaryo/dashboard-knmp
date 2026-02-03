<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    protected $table = 'contracts';
    protected $fillable = ['master_periods_id', 'nama_kegiatan', 'nomor_kontrak', 'nilai_kontrak', 'nama_ppk', 'unit_kerja', 'konstruksi', 'tanggal_kontrak', 'nomor_spmk', 'tanggal_spmk'];

    public function locations(): HasMany
    {
        return $this->hasMany(ContractLocation::class, 'contracts_id');
    }

    public function master_period(): BelongsTo
    {
        return $this->belongsTo(MasterPeriod::class, 'master_periods_id');
    }
}
