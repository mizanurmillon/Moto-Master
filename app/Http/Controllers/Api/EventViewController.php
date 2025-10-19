<?php

namespace App\Http\Controllers\Api;

use App\Models\EventView;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EventViewController extends Controller
{
    use ApiResponse;
    
    public function eventView($id)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $eventView = EventView::where('user_id', $user->id)->where('event_id', $id)->first();

        if (!$eventView) {
            $eventView = EventView::create([
                'user_id' => $user->id,
                'event_id' => $id,
            ]);
        }

        return $this->success($eventView, 'Event View fetched successfully');
    }
}
