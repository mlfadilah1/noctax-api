<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; 
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'season' => 'required|integer|min:1',
            'problem_statement' => 'required|string',
            'features' => 'required|array',
            'tech_stack' => 'required|array',
            'status' => 'required|in:planning,in_progress,deployed,completed',
            'demo_link' => 'nullable|url',
            'github_link' => 'nullable|url',
            'youtube_link' => 'nullable|url',
            'is_featured' => 'boolean',
        ];

        // LOGIKA DINAMIS UNTUK FILE UPLOAD
        // Jika sedang Create (POST), gambar wajib. Jika Edit (PUT/PATCH), gambar opsional.
        if ($this->isMethod('post')) {
            $rules['thumbnail'] = 'required|image|mimes:jpeg,png,jpg,webp|max:2048'; // Max 2MB
        } else {
            $rules['thumbnail'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
        }

        return $rules;
    }
}