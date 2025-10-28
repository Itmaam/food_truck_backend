<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class FavoriteController extends Controller
{
    /**
     * Display a listing of the user's favorite food trucks.
     */
    public function index()
    {
        $favorites = Favorite::with(['foodTruck.images'])
            ->where('user_id', Auth::id())
            ->get();

        return response()->json($favorites);
    }

    /**
     * Add a food truck to favorites.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'food_truck_id' => 'required|exists:food_trucks,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if already favorited
        $existing = Favorite::where('user_id', Auth::id())
            ->where('food_truck_id', $request->food_truck_id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Food truck already in favorites'], 409);
        }

        $favorite = Favorite::create([
            'user_id' => Auth::id(),
            'food_truck_id' => $request->food_truck_id
        ]);

        return response()->json($favorite->load('foodTruck'), 201);
    }

    /**
     * Remove a food truck from favorites.
     */
    public function destroy($foodTruckId)
    {
        $favorite = Favorite::where('user_id', Auth::id())
            ->where('food_truck_id', $foodTruckId)
            ->first();

        if (!$favorite) {
            return response()->json(['message' => 'Favorite not found'], 404);
        }

        $favorite->forceDelete();

        return response()->json(['message' => 'Favorite removed']);
    }

    /**
     * Check if a food truck is favorited by the user.
     */
    public function check($foodTruckId)
    {
        $isFavorite = Favorite::where('user_id', Auth::id())
            ->where('food_truck_id', $foodTruckId)
            ->exists();

        return response()->json(['is_favorite' => $isFavorite]);
    }
}
