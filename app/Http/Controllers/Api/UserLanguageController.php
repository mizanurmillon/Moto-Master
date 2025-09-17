<?php

namespace App\Http\Controllers\Api;

use App\Traits\ApiResponse;
use App\Models\UserLanguage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserLanguageController extends Controller
{
    use ApiResponse;

    public function setLanguage(Request $request)
    {
        $user = auth()->user();
        
        if(!$user) {
            return $this->error('User not found', 404);
        }

        $data = UserLanguage::where('user_id', $user->id)->first();

        if($data) {
            $data->update([
                'language' => $request->language
            ]);
            return $this->success($data, 'Language updated successfully', 200);
        } else {
            $data = UserLanguage::create([
                'user_id' => $user->id,
                'language' => $request->language
            ]);
            return $this->success($data, 'Language updated successfully', 200);
        }
    }
}
