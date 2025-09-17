<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RidePlan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $hidden = [
        'updated_at',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function avoidances()
    {
        return $this->hasMany(Avoidance::class);
    }

    public function rideSummaries()
    {
        return $this->hasOne(RideSummary::class);
    }
}
