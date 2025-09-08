<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'news_feed_id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function newsFeed()
    {
        return $this->belongsTo(NewsFeed::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
