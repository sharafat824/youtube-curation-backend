<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FavoriteResource;
use App\Http\Resources\ShortResource;
use App\Models\Favorite;
use App\Models\Short;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Display a listing of user's favorite shorts.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min($request->input('per_page', 15), 50);
        
        $favorites = Favorite::with(['short.category'])
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'data' => FavoriteResource::collection($favorites),
            'meta' => [
                'current_page' => $favorites->currentPage(),
                'per_page' => $favorites->perPage(),
                'total' => $favorites->total(),
                'last_page' => $favorites->lastPage(),
            ],
        ]);
    }

    /**
     * Toggle favorite status for a short.
     */
    public function toggle(Request $request, Short $short): JsonResponse
    {
        $user = $request->user();
        
        $favorite = Favorite::where('user_id', $user->id)
            ->where('short_id', $short->id)
            ->first();

        if ($favorite) {
            // Remove from favorites
            $favorite->delete();
            
            return response()->json([
                'message' => 'Short removed from favorites',
                'is_favorited' => false,
            ]);
        }

        // Add to favorites
        Favorite::create([
            'user_id' => $user->id,
            'short_id' => $short->id,
        ]);

        return response()->json([
            'message' => 'Short added to favorites',
            'is_favorited' => true,
        ], 201);
    }
}
