<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShortRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'sometimes|exists:categories,id',
            'title' => 'sometimes|string|max:255',
            'youtube_video_id' => 'sometimes|string|max:20',
            'youtube_channel_name' => 'sometimes|string|max:255',
            'thumbnail_url' => 'sometimes|url',
            'duration_seconds' => 'sometimes|integer|min:1|max:60',
            'orientation' => 'sometimes|in:vertical',
            'status' => 'sometimes|in:active,inactive',
        ];
    }

    /**
     * Get custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.exists' => 'The selected category does not exist.',
            'duration_seconds.max' => 'YouTube Shorts must be 60 seconds or less.',
            'thumbnail_url.url' => 'Please provide a valid thumbnail URL.',
        ];
    }
}
