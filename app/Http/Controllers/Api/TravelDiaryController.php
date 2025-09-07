<?php

namespace App\Http\Controllers\Api;

use App\Models\TravelDiary;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\TravelDiaryImage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TravelDiaryController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = TravelDiary::with('images')->where('user_id', $user->id)->get();

        if ($data->isEmpty()) {
            return $this->error([], 'No travel diaries found for this user', 404);
        }

        return $this->success($data, 'Travel Diaries retrieved successfully', 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:4550',
            'images' => 'required|array',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:50120', // Each image must be an image file
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = TravelDiary::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $fileName = uploadImage($file, 'travel_diary'); // Assuming uploadImage is a helper function
                TravelDiaryImage::create([
                    'travel_diary_id' => $data->id, // Now we have an ID
                    'image_path'           => $fileName,
                ]);
            }
        }

        if (!$data) {
            return $this->error([], 'Failed to create Travel Diary', 500);
        }

        $data->load('images');

        return $this->success($data, 'Travel Diary created successfully', 200);
    }

    public function show($id)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = TravelDiary::with('images')->where('user_id', $user->id)->find($id);

        if (!$data) {
            return $this->error([], 'Travel Diary not found', 404);
        }

        return $this->success($data, 'Travel Diary retrieved successfully', 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:4550',
            'images' => 'array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:50120', // Each image must be an image file
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = TravelDiary::with('images')->where('user_id', $user->id)->find($id);

        if (!$data) {
            return $this->error([], 'Travel Diary not found', 404);
        }

        $data->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {
            // Delete existing images
            foreach ($data->images as $image) {
                $imagePath = public_path($image->image_path);
                
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }

                $image->delete();
            }
            foreach ($request->file('images') as $file) {
                $fileName = uploadImage($file, 'travel_diary'); // Assuming uploadImage is a helper function
                TravelDiaryImage::create([
                    'travel_diary_id' => $data->id, // Now we have an ID
                    'image_path'           => $fileName,
                ]);
            }
        }

        $data->load('images');

        return $this->success($data, 'Travel Diary updated successfully', 200);
    }

    public function destroy($id)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = TravelDiary::with('images')->where('user_id', $user->id)->find($id);

        if (!$data) {
            return $this->error([], 'Travel Diary not found', 404);
        }

        // Delete associated images
        foreach ($data->images as $image) {
            $imagePath = public_path($image->image_path);
            
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }

            $image->delete();
        }

        $data->delete();

        return $this->success([], 'Travel Diary deleted successfully', 200);
    }
}
