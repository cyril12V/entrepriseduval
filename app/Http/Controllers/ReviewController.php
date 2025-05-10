<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Get all reviews ordered by creation date (most recent first).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $reviews = Review::orderBy('created_at', 'desc')->get();
        
        return response()->json($reviews);
    }

    /**
     * Store a new review.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required',
        ]);

        $review = Review::create($validated);

        return response()->json($review, 201);
    }
}
