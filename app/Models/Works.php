<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Works extends Model
{
    protected $table = 'works';
    protected $fillable = ['contract_locations_id', 'adendums_id', 'master_works_id', 'bobot', 'nilai_pekerjaan'];

    public function locations(): BelongsTo
    {
        return $this->belongsTo(ContractLocation::class, 'contract_locations_id');
    }

    public function masterWork(): BelongsTo
    {
        return $this->belongsTo(MasterWork::class, 'master_work_id');
    }
}
