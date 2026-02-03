<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeekPlans extends Model
{
    protected $table = 'week_plans';
    protected $fillable = ['works_id', 'minggu', 'nilai_rencana', 'is_filled'];

    public function work(): BelongsTo
    {
        return $this->belongsTo(Works::class, 'works_id');
    }

    public function realisation(): HasMany
    {
        return $this->hasMany(Realitation::class, 'week_plans_id');
    }
}
