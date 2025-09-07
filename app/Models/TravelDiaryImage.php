<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelDiaryImage extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'travel_diary_id' => 'integer',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function travelDiary()
    {
        return $this->belongsTo(TravelDiary::class);
    }

}
