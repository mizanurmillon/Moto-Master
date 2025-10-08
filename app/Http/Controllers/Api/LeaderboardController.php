<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\RideSummary;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LeaderboardController extends Controller
{
    use ApiResponse;
    
     // Main endpoint
    public function index(Request $request)
    {
        $type = $request->get('type', 'trip');   // trip or mileage
        $filter = $request->get('filter', 'week'); // day, week, month, year

        if ($type === 'trip') {
            $data = $this->leaderboardByTrip($filter);
        } 

        if ($type === 'mileage') {
            $data = $this->leaderboardByMileage($filter);
        }

        return $this->success($data, 'Leaderboard data fetched successfully', 200);
    }

    // By Trip
    private function leaderboardByTrip($filter)
    {
        $query = RideSummary::query()
                ->selectRaw('users.id, users.name, users.avatar, COUNT(ride_summaries.id) as total_trips')
                ->join('ride_plans', 'ride_summaries.ride_plan_id', '=', 'ride_plans.id')
                ->join('users', 'ride_plans.user_id', '=', 'users.id')
                ->groupBy('users.id', 'users.name', 'users.avatar');

        $this->applyFilter($query, $filter);

        return $query->orderByDesc('total_trips')->get();
    }

     // By Mileage
    private function leaderboardByMileage($filter)
    {
        $query = RideSummary::query()
                ->selectRaw('users.id, users.name, users.avatar, SUM(ride_summaries.distance) as total_distance')
                ->join('ride_plans', 'ride_summaries.ride_plan_id', '=', 'ride_plans.id')
                ->join('users', 'ride_plans.user_id', '=', 'users.id')
                ->groupBy('users.id', 'users.name', 'users.avatar')
                ->orderByDesc('total_distance');

        $this->applyFilter($query, $filter);

        return $query->orderByDesc('total_distance')->get();
    }

     // Filter method
    private function applyFilter($query, $filter)
    {
        if ($filter === 'day') {
            $query->whereDate('ride_summaries.created_at', Carbon::today());
        } elseif ($filter === 'week') {
            $query->whereBetween('ride_summaries.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
        } elseif ($filter === 'month') {
            $query->whereMonth('ride_summaries.created_at', Carbon::now()->month);
        } elseif ($filter === 'year') {
            $query->whereYear('ride_summaries.created_at', Carbon::now()->year);
        }
    }
}
