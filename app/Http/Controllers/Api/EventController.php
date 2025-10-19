<?php

namespace App\Http\Controllers\Api;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventImage;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    use ApiResponse;

    public function index()
    {

        $events = Event::with('user:id,name,avatar', 'images')->withCount('views')->latest()->get();

        if ($events->isEmpty()) {
            return $this->error([], 'No events found', 404);
        }

        return $this->success($events, 'Events retrieved successfully', 200);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'event_title' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_location' => 'required|string|max:255',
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

        $data = Event::create([
            'user_id' => $user->id,
            'event_title' => $request->event_title,
            'event_date' => $request->event_date,
            'event_location' => $request->event_location,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $fileName = uploadImage($file, 'events'); // Assuming uploadImage is a helper function
                EventImage::create([
                    'event_id' => $data->id, // Now we have an ID
                    'image_path'           => $fileName,
                ]);
            }
        }

        if (!$data) {
            return $this->error([], 'Event not created', 500);
        }

        $data->load('images');

        return $this->success($data, 'Event created successfully', 201);
    }

    public function myEvents()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $events = Event::with('images')->withCount('views')->where('user_id', $user->id)->latest()->get();

        if ($events->isEmpty()) {
            return $this->error([], 'No events found for this user', 404);
        }

        return $this->success($events, 'User events retrieved successfully', 200);
    }
}
