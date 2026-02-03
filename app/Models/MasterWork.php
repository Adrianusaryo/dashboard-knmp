<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterWork extends Model
{
    protected $table = 'master_works';
    protected $fillable = ['nama_pekerjaan', 'deskripsi'];

    public function location(): BelongsTo
    {
        return $this->belongsTo(ContractLocation::class, 'locations_id');
    }
    public function weeklyPlans(): HasMany
    {
        return $this->hasMany(WeekPlans::class, 'works_id');
    }
}
