<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    public function index($foodTruckId)
    {
        try {
            $reviews = Review::with(['user'])
                ->where('food_truck_id', $foodTruckId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $reviews
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch reviews'
            ], 500);
        }
    }

    public function store(Request $request, $foodTruckId)
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // find or create review if review_id exists
            $review = Review::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'food_truck_id' => $foodTruckId
                ],
                [
                    'rating' => $request->rating,
                    'comment' => $request->comment
                ]
            );

            return response()->json([
                'success' => true,
                'data' => $review
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit review'
            ]);

            return response()->json([
                'success' => true,
                'data' => $review
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit review'
            ], 500);
        }
    }
}
