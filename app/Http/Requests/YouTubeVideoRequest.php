<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class YouTubeVideoRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; 
    }

    public function rules(): array 
    {
        return [
            'title'          => 'required|string|max:255',
            'video_id'       => 'required|string|max:100',
            'season_number'  => 'nullable|integer',
            'episode_number' => 'nullable|integer',
            'description'    => 'nullable|string',
        ];
    }
}