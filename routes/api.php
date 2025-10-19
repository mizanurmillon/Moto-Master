<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\EventViewController;
use App\Http\Controllers\Api\LeaderboardController;
use App\Http\Controllers\Api\LikeController;
use App\Http\Controllers\Api\NewsFeedController;
use App\Http\Controllers\Api\RidePlanController;
use App\Http\Controllers\Api\RouteController;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\TravelDiaryController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserLanguageController;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
//Social Login
Route::post('/social-login', [SocialAuthController::class, 'socialLogin']);

//Register API
Route::controller(RegisterController::class)->prefix('users/register')->group(function () {
    // User Register
    Route::post('/', 'userRegister');

    // Verify OTP
    Route::post('/otp-verify', 'otpVerify');

    // Resend OTP
    Route::post('/otp-resend', 'otpResend');
});

//Login API
Route::controller(LoginController::class)->prefix('users/login')->group(function () {

    // User Login
    Route::post('/', 'userLogin');

    // Verify Email
    Route::post('/email-verify', 'emailVerify');

    // Resend OTP
    Route::post('/otp-resend', 'otpResend');

    // Verify OTP
    Route::post('/otp-verify', 'otpVerify');

    //Reset Password
    Route::post('/reset-password', 'resetPassword');
});

Route::group(['middleware' => ['jwt.verify']], function () {

    Route::controller(UserController::class)->prefix('users')->group(function () {
        Route::get('/data', 'userData');
        Route::post('/data/update', 'userUpdate');
        Route::post('/password/change', 'passwordChange');
        Route::post('/logout', 'logoutUser');
        Route::delete('/delete', 'deleteUser');
    });

    //set user language
    Route::controller(UserLanguageController::class)->group(function () {
        Route::post('/language/set', 'setLanguage');
    });


    //Event Routes Here
    Route::controller(EventController::class)->group(function () {
        Route::get('/events', 'index');
        Route::post('/events/create', 'store');
        Route::get('/my-events', 'myEvents');
    });

    Route::controller(EventViewController::class)->group(function () {
        Route::get('/event-view/{id}', 'eventView');
    });

    //Travel Diary Routes Here
    Route::controller(TravelDiaryController::class)->group(function () {
        Route::get('/travel-diaries', 'index');
        Route::post('/travel-diaries/create', 'store');
        Route::get('/travel-diary/{id}', 'show');
        Route::post('/travel-diary/{id}/update', 'update');
        Route::delete('/travel-diary/{id}/delete', 'destroy');
    });

    //News Feed Routes Here
    Route::controller(NewsFeedController::class)->group(function () {
        Route::get('/news-feeds', 'index');
        Route::post('/news-feeds/create', 'store');
        Route::get('/news-feed/{id}', 'show');
    });

    Route::controller(LikeController::class)->group(function () {
        Route::post('/like/{id}', 'like');
    });

    Route::controller(CommentController::class)->group(function () {
        Route::post('/comment/{id}', 'comment');
    });

    //Ride Plan Routes Here
    Route::controller(RidePlanController::class)->group(function () {
        Route::get('/ride-plans', 'index');
        Route::post('/ride-plans/create', 'store');
        Route::get('/ride-plan/{id}', 'show');
    });

    //Route Leader board here
    Route::controller(LeaderboardController::class)->group(function () {
        Route::get('/leader-board', 'index');
    });

    
    Route::get('/route', [RouteController::class, 'getRoute']);

});
