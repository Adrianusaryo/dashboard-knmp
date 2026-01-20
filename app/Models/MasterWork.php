<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterWork extends Model
{
    protected $table = 'master_works';
    protected $fillable = ['nama_pekerjaan', 'deskripsi'];

    public function location()
    {
        return $this->belongsTo(ContractLocation::class, 'locations_id');
    }
    public function weeklyPlans()
    {
        return $this->hasMany(WeekPlans::class, 'works_id');
    }
}
