<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RideSummary extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'ride_plan_id' => 'integer',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function ridePlan()
    {
        return $this->belongsTo(RidePlan::class);
    }
}
