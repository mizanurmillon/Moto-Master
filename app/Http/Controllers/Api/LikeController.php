<?php

namespace App\Http\Controllers\Api;

use App\Models\NewsFeed;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LikeController extends Controller
{
    use ApiResponse;
    
    public function like($id)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $newsFeed = NewsFeed::find($id);

        if (!$newsFeed) {
            return $this->error([], 'News Feed not found', 404);
        }

        $like = $newsFeed->likes()->where('user_id', $user->id)->first();

        if ($like) {
            $like->delete();
            return $this->success([], 'Like removed successfully', 200);
        } else {
            $newsFeed->likes()->create([
                'user_id' => $user->id,
            ]);
            return $this->success([], 'Like added successfully', 200);
        }

    }
}
