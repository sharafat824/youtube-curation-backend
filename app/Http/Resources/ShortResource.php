<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShortResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'youtube_video_id' => $this->youtube_video_id,
            'youtube_channel_name' => $this->youtube_channel_name,
            'thumbnail_url' => $this->thumbnail_url,
            'embed_url' => $this->embed_url,
            'duration_seconds' => $this->duration_seconds,
            'orientation' => $this->orientation,
            'status' => $this->status,
            'views' => $this->views,
            'is_favorited' => $this->when(
                auth()->check(),
                fn () => $this->favoritedBy->contains('id', auth()->id())
            ),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
