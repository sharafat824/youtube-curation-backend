<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShortRequest;
use App\Http\Requests\UpdateShortRequest;
use App\Http\Resources\ShortResource;
use App\Models\Category;
use App\Models\Short;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShortController extends Controller
{
    /**
     * Display a paginated listing of shorts.
     * Supports infinite scroll with cursor pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min($request->input('per_page', 15), 50);
        
        $query = Short::with('category')
            ->active()
            ->validShorts()
            ->orderBy('created_at', 'desc');

        // Filter by category slug
        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Load favorites relation for authenticated users
        if (auth()->check()) {
            $query->with(['favoritedBy' => function ($q) {
                $q->where('user_id', auth()->id());
            }]);
        }

        // Use cursor pagination for infinite scroll
        $shorts = $query->cursorPaginate($perPage);

        return response()->json([
            'data' => ShortResource::collection($shorts),
            'meta' => [
                'path' => $request->url(),
                'per_page' => $shorts->perPage(),
                'next_cursor' => $shorts->nextCursor()?->encode(),
                'prev_cursor' => $shorts->previousCursor()?->encode(),
            ],
        ]);
    }

    /**
     * Display the specified short.
     */
    public function show(Short $short): JsonResponse
    {
        $short->load('category');
        
        // Load favorite status for authenticated users
        if (auth()->check()) {
            $short->load(['favoritedBy' => function ($q) {
                $q->where('user_id', auth()->id());
            }]);
        }

        // Increment view count
        $short->incrementViews();

        return response()->json([
            'data' => new ShortResource($short),
        ]);
    }

    /**
     * Store a newly created short.
     * Admin only.
     */
    public function store(StoreShortRequest $request): JsonResponse
    {
        $short = Short::create($request->validated());
        $short->load('category');

        return response()->json([
            'message' => 'Short created successfully',
            'data' => new ShortResource($short),
        ], 201);
    }

    /**
     * Update the specified short.
     * Admin only.
     */
    public function update(UpdateShortRequest $request, Short $short): JsonResponse
    {
        $short->update($request->validated());
        $short->load('category');

        return response()->json([
            'message' => 'Short updated successfully',
            'data' => new ShortResource($short),
        ]);
    }

    /**
     * Remove the specified short.
     * Admin only.
     */
    public function destroy(Short $short): JsonResponse
    {
        $short->delete();

        return response()->json([
            'message' => 'Short deleted successfully',
        ]);
    }
}
