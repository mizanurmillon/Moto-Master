<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsFeed;
use App\Models\NewsFeedImage;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewsFeedController extends Controller
{
    use ApiResponse;
    
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = NewsFeed::with('user:id,name,avatar','images')->withCount('likes')->withCount('comments')->latest()->get();

        $is_liked = false;

        foreach ($data as $feed) {
            foreach ($feed->likes as $like) {
                if ($like->user_id == $user->id) {
                    $is_liked = true;
                    break;
                }
            }
            $feed->is_liked = $is_liked;
            $is_liked = false;
        }

        if ($data->isEmpty()) {
            return $this->error([], 'No news feeds found', 404);
        }

        return $this->success($data, 'News Feeds fetched successfully');
    }

    public function store(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'description' => 'required|string|max:4550',
            'images' => 'array',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:50120', // Each image must be an image file
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = NewsFeed::create([
            'user_id' => $user->id,
            'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $fileName = uploadImage($file, 'news_feed'); // Assuming uploadImage is a helper function
                NewsFeedImage::create([
                    'news_feed_id' => $data->id, // Now we have an ID
                    'image_path' => $fileName,
                ]);
            }
        }

        if (!$data) {
            return $this->error([], 'News Feed not created', 404);
        }

        $data->load('images');

        return $this->success($data, 'News Feed created successfully');
    }

    public function show($id)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = NewsFeed::with('user:id,name,avatar','images','comments.user:id,name,avatar')->withCount('likes')->withCount('comments')->find($id);

        $is_liked = false;

        foreach ($data->likes as $like) {
            if ($like->user_id == $user->id) {
                $is_liked = true;
                break;
            }
        }
        $data->is_liked = $is_liked;

        if (!$data) {
            return $this->error([], 'News Feed not found', 404);
        }

        return $this->success($data, 'News Feed fetched successfully');
    }
}
