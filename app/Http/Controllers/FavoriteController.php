<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // get favorite products for a user
    public function index(): JsonResponse
    {
        $user = auth()->user();

        $favorites = $user->products()->get();

        return response()->json([
            'message' => 'Favorites retrieved successfully!',
            'data' => $favorites,
        ]);
    }


    // add product to favorites
    public function addToFavorites(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = auth()->user();
        $productId = $request->product_id;

        if ($user->products()->where('product_id', $productId)->exists()) {
            return response()->json([
                'message' => 'Product is already in your favorites.',
            ], 400);
        }


        $user->products()->attach($productId);

        return response()->json([
            'message' => 'Product added to favorites successfully!',
        ]);
    }


    // remove product from favorites
    public function removeFromFavorites(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = auth()->user();
        $productId = $request->product_id;


        if (!$user->products()->where('product_id', $productId)->exists()) {
            return response()->json([
                'message' => 'Product is not in your favorites.',
            ], 400);
        }


        $user->products()->detach($productId);

        return response()->json([
            'message' => 'Product removed from favorites successfully!',
        ]);
    }
}
