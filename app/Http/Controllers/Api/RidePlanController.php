<?php

namespace App\Http\Controllers\Api;

use App\Models\RidePlan;
use App\Models\Avoidance;
use App\Models\RideSummary;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class RidePlanController extends Controller
{
    use ApiResponse;

    public function index() {

        $user = auth()->user();
        
        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = RidePlan::where('user_id', $user->id)
                            ->with('rideSummaries:id,ride_plan_id,title')
                            ->select('id', 'created_at')
                            ->get();

        if ($data->isEmpty()) {
            return $this->error([], 'No ride plans found for this user', 404);
        }

        return $this->success($data, 'Ride plans fetched successfully', 200);

    }

    public function show($id) {

        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        $data = RidePlan::where('user_id', $user->id)
                            ->where('id', $id)
                            ->with('rideSummaries:id,ride_plan_id,title,distance,duration,avg_speed,elevation_gain,max_speed')
                            ->select('id', 'route_type', 'created_at')
                            ->first();

        if (!$data) {
            return $this->error([], 'No ride plan found for this user', 404);
        }

        return $this->success($data, 'Ride plan fetched successfully', 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_point' => 'required|string|max:255',
            'end_point' => 'required|string|max:255',
            'wey_stop' => 'nullable|string|max:255',
            'title'       => 'required|string|max:255',
            'distance'    => 'required|string',
            'duration'    => 'required|string',
            'avg_speed'   => 'required|string',
            'elevation_gain' => 'nullable|string',
            'max_speed'   => 'nullable|string',
            'avoidances'  => 'nullable|array',
            'avoidances.*' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User not found', 404);
        }

        try {

            DB::beginTransaction();

            $data = RidePlan::create([
                'user_id' => $user->id,
                'start_point' => $request->start_point,
                'end_point' => $request->end_point,
                'wey_stop' => $request->wey_stop,
                'route_type' => $request->route_type,
            ]);

            RideSummary::create([
                'ride_plan_id' => $data->id,
                'title' => $request->title,
                'distance' => $request->distance,
                'duration' => $request->duration,
                'avg_speed' => $request->avg_speed,
                'elevation_gain' => $request->elevation_gain,
                'max_speed' => $request->max_speed
            ]);

            if($request->has('avoidances')) {
                foreach ($request->avoidances as $avoidance) {
                    Avoidance::create([
                        'ride_plan_id' => $data->id,
                        'avoidance' => $avoidance
                    ]);
                }
            }

            DB::commit();

            $data->load(['rideSummaries','avoidances']);

            return $this->success($data, 'Ride plan created successfully', 201);


        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error([], $e->getMessage(), 500);
        }
    }
}
