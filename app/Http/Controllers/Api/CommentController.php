<?php

namespace App\Http\Controllers\Api;

use App\Models\Comment;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    use ApiResponse;
    
    public function comment(Request $request, $id) 
    {
        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 400);
        }

        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User Not Found', 404);
        }

        $comment = Comment::create([
            'user_id' => $user->id,
            'news_feed_id' => $id,
            'comment' => $request->comment,
        ]);

        if (!$comment) {
            return $this->error([], 'Comment Not Created', 500);
        }

        return $this->success($comment, 'Comment Created Successfully', 201);
    }
}
