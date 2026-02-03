<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterPeriod extends Model
{
    protected $table = 'master_periods';
    protected $fillable = ['nama_tahap', 'tahun'];

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'master_periods_id');
    }
}
