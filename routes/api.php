<?php

use App\Http\Controllers\Auth\OtpPasswordResetController;
use App\Http\Controllers\CatrgoriesApiController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FoodTruckApiController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SubCatrgoriesApiController;
use App\Http\Controllers\UserApiController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;



use App\Http\Controllers\FcmTokenController; // Create this controller
use App\Http\Controllers\NotificationController;


// add artisan command execute
Route::get('/artisan/{command}', function (Request $request, $command) {
    //check access key
    $accessKey = $request->input('access');
    if ($accessKey !== 'munnaKhan') {
        return response()->json([
            'success' => false,
            'message' => "Unauthorized",
        ], 403);
    }
    $exitCode = Artisan::call($command);
    return response()->json([
        'success' => true,
        'message' => "Command executed successfully",
        'output' => Artisan::output(),
        'exit_code' => $exitCode
    ]);
})->where('command', '.*'); // Allow any command


Route::post('/fcm-token', [FcmTokenController::class, 'store']); // Protect with auth

Route::get('/privacy-policy', function () {
    $privacyPolicy = \App\Models\PrivacyPolicy::active()->first();
    if (!$privacyPolicy) {
        return response()->json(['error' => 'Privacy policy not found'], 404);
    }
    return response()->json([
        'content' => $privacyPolicy->content,
        'content_ar' => $privacyPolicy->content_ar,
        'version' => $privacyPolicy->version,
        'effective_date' => $privacyPolicy->effective_date,
        'last_updated_by' => $privacyPolicy->last_updated_by,
    ]);
})->name('privacy-policy');

// Terms of Service
Route::get('/terms-and-conditions', function () {
    $tos = \App\Models\TOS::active()->first();
    if (!$tos) {
        return response()->json(['error' => 'Terms of Service not found'], 404);
    }
    return response()->json([
        'content' => $tos->content,
        'content_ar' => $tos->content_ar,
        'version' => $tos->version,
        'effective_date' => $tos->effective_date,
        'last_updated_by' => $tos->last_updated_by,
    ]);
})->name('terms-of-service');

// contact us
Route::get('/contact-us', function () {
    $contactUs = \App\Models\ContactInfo::active()->first();
    if (!$contactUs) {
        return response()->json(['error' => 'Contact Us information not found'], 404);
    }
    return response()->json([
        'email' => $contactUs->email,
        'phone' => $contactUs->phone,
        'address' => $contactUs->address,
    ]);
})->name('contact-us');

Route::post('/contact-us', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'required|string',
    ]);

    \App\Models\ContactUs::create($request->only(['name', 'email', 'message']));

    return response()->json(['message' => 'Message sent successfully'], 201);
})->name('contact-us.store');

//get restaurant types
Route::get('/restaurant-types', function () {
    $restaurantTypes = \App\Models\RestaurantType::where('is_active', true)->get();
    return response()->json($restaurantTypes->map(function ($type) {
        return [
            'id' => $type->id,
            'name' => $type->name,
            'image' => $type->image_url, // Assuming you have an accessor for image URL
        ];
    }));
})->name('restaurant-types');

Route::post('/password/otp', [OtpPasswordResetController::class, 'sendOtp']);
Route::post('/password/verify', [OtpPasswordResetController::class, 'verifyOtp']);
Route::post('/password/reset', [OtpPasswordResetController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead']);
    // Route::post('/notifications', [NotificationController::class, 'store']); // For admin use
});

Route::group(['prefix' => 'user'], function () {

    Route::get('/me', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');
    Route::delete('/me', [UserApiController::class, 'deleteAccount'])->middleware('auth:sanctum');


    Route::group(['prefix' => 'auth'], function () {
        Route::post('/signup', [UserApiController::class, 'emailSignup'])->middleware('web')->withoutMiddleware(VerifyCsrfToken::class);
        Route::post('/signup', [UserApiController::class, 'emailSignup'])->middleware('web')->withoutMiddleware(VerifyCsrfToken::class);
        Route::post('/login', [UserApiController::class, 'login'])->middleware('web')->withoutMiddleware(VerifyCsrfToken::class);

        Route::group(['prefix' => 'google'], function () {
            Route::post('/auth', [UserApiController::class, 'authByGoogle'])->middleware('web')->withoutMiddleware(VerifyCsrfToken::class);
        });
        Route::group(['prefix' => 'apple'], function () {
            Route::post('/auth', [UserApiController::class, 'appleLogin'])->middleware('web')->withoutMiddleware(VerifyCsrfToken::class);
        });
    });
    Route::post('/logout', [UserApiController::class, 'logout'])->middleware('web')->withoutMiddleware(VerifyCsrfToken::class);
});
//non-auth routes
Route::crud('/categories', CatrgoriesApiController::class);
Route::crud('/sub-categories', SubCatrgoriesApiController::class);


Route::prefix('favorites')->middleware('auth:sanctum')->group(function () {
    Route::get('/list', [FavoriteController::class, 'index']);
    Route::post('/', [FavoriteController::class, 'store']);
    Route::delete('/{foodTruckId}', [FavoriteController::class, 'destroy']);
    Route::get('/check/{foodTruckId}', [FavoriteController::class, 'check']);
});
Route::prefix('food-truck')->middleware('auth:sanctum')->group(function () {
    Route::get('/list', [FoodTruckApiController::class, 'list'])->withoutMiddleware('auth:sanctum');
    Route::get('/nearby', [FoodTruckApiController::class, 'nearby'])->withoutMiddleware('auth:sanctum');
    Route::get('/my-trucks', [FoodTruckApiController::class, 'myTrucks']);

    // CRUD endpoints
    Route::post('/create', [FoodTruckApiController::class, 'store']);
    Route::get('/{id}', [FoodTruckApiController::class, 'show'])->withoutMiddleware('auth:sanctum');;
    Route::put('/update/{id}', [FoodTruckApiController::class, 'update']);
    Route::delete('/{id}', [FoodTruckApiController::class, 'destroy']);

    // Custom endpoints
    Route::get('/{id}/categories', [FoodTruckApiController::class, 'getCategories']);
    Route::get('/{id}/sub-categories', [FoodTruckApiController::class, 'getSubCategories']);
    Route::get('/{id}/menu-items', [FoodTruckApiController::class, 'getMenuItems']);;
    Route::post('/{id}/menu-items/{menuItemId}/image', [FoodTruckApiController::class, 'uploadMenuItemImage'])->withoutMiddleware('auth:sanctum');

    //review-routes
    Route::get('/{foodTruckId}/reviews', [ReviewController::class, 'index'])->withoutMiddleware('auth:sanctum');
    Route::post('/{foodTruckId}/reviews', [ReviewController::class, 'store']);


    // Image handling
    Route::post('/{id}/upload-images', [FoodTruckApiController::class, 'uploadImages']);
    Route::delete('/{id}/delete-image', [FoodTruckApiController::class, 'deleteImage']);
});
