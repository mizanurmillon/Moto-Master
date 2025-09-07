<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelDiary extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $hidden = [
        'updated_at',
    ];

    public function images()
    {
        return $this->hasMany(TravelDiaryImage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
