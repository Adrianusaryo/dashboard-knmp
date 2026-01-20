<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    protected $table = 'contracts';
    protected $fillable = ['nama_kegiatan', 'master_tahapan_id', 'nomor_kontrak', 'nilai_kontrak', 'nama_ppk', 'unit_kerja', 'konstruksi', 'tanggal_kontrak', 'nomor_spmk', 'tanggal_spmk'];

    protected $casts = [
        'tanggal_kontrak' => 'date'
    ];

    public function locations(): HasMany
    {
        return $this->hasMany(ContractLocation::class, 'contracts_id');
    }
}
