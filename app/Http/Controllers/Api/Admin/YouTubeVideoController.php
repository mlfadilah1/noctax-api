<?php

namespace App\Http\Controllers\Api\Admin;

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\YouTubeVideoRequest;
use App\Models\YouTubeVideo;

class YouTubeVideoController extends Controller
{
    public function index() 
    { 
        return response()->json([
            'success' => true, 
            'data' => YouTubeVideo::latest()->paginate(10)
        ]); 
    }

    public function store(YouTubeVideoRequest $request) 
    { 
        return response()->json([
            'success' => true, 
            'message' => 'Video berhasil ditambahkan.',
            'data' => YouTubeVideo::create($request->validated())
        ], 201); 
    }

    public function show(YouTubeVideo $youtubeVideo) 
    { 
        return response()->json([
            'success' => true, 
            'data' => $youtubeVideo
        ]); 
    }

    public function update(YouTubeVideoRequest $request, YouTubeVideo $youtubeVideo) 
    { 
        $youtubeVideo->update($request->validated()); 
        
        return response()->json([
            'success' => true, 
            'message' => 'Data video berhasil diperbarui.',
            'data' => $youtubeVideo
        ]); 
    }

    public function destroy(YouTubeVideo $youtubeVideo) 
    { 
        $youtubeVideo->delete(); 
        
        return response()->json([
            'success' => true, 
            'message' => 'Video berhasil dihapus dari sistem!'
        ]); 
    }
}