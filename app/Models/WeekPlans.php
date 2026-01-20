<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeekPlans extends Model
{
    protected $table = 'week_plans';
    protected $fillable = ['works_id', 'minggu', 'nilai_rencana'];

    public function work(): BelongsTo
    {
        return $this->belongsTo(Works::class, 'works_id');
    }
}
