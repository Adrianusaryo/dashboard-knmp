<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Realitation extends Model
{
    protected $table = 'realisations';
    protected $fillable = ['locations_id', 'week_plans_id', 'nilai_realisasi'];

    public function location(): BelongsTo
    {
        return $this->belongsTo(ContractLocation::class, 'locations_id');
    }

    public function weekPlan(): BelongsTo
    {
        return $this->belongsTo(WeekPlans::class, 'week_plans_id');
    }
}
