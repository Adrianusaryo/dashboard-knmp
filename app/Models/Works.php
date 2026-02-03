<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Works extends Model
{
    protected $table = 'works';
    protected $fillable = ['locations_id', 'adendums_id', 'master_works_id', 'bobot', 'nilai_pekerjaan'];

    public function weekPlans(): HasMany
    {
        return $this->hasMany(WeekPlans::class, 'works_id');
    }

    public function locations(): BelongsTo
    {
        return $this->belongsTo(ContractLocation::class, 'locations_id');
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Adendum::class, 'adendums_id');
    }

    public function masterWork(): BelongsTo
    {
        return $this->belongsTo(MasterWork::class, 'master_works_id');
    }
}
