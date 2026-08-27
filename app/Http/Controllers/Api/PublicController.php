<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequestOrder;
use App\Http\Requests\StoreMessageRequest;
use App\Models\{Project, Article, YouTubeVideo, Service, ServiceRequest, Message};
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function getYoutubeVideos()
    {
        // Mengambil video terbaru untuk ditampilkan di halaman depan
        return response()->json([
            'success' => true,
            'data' => YouTubeVideo::latest()->paginate(6) 
        ]);
    }
    // GET Data (Optimasi Select & Pagination)
    public function getProjects(Request $request) {
        $query = Project::select(['id', 'title', 'slug', 'tagline', 'season', 'tech_stack', 'thumbnail_url', 'is_featured', 'views_count', 'created_at']);
        if ($request->has('season')) $query->where('season', $request->season);
        return response()->json(['success' => true, 'data' => $query->latest()->paginate(9)]);
    }
    public function getProjectDetail($slug) {
        $project = Project::where('slug', $slug)->firstOrFail();
        $project->increment('views_count');
        return response()->json(['success' => true, 'data' => $project]);
    }
    public function getArticles() {
        return response()->json(['success' => true, 'data' => Article::select(['id', 'title', 'slug', 'category', 'published_at', 'views_count', 'created_at'])->where('status', 'published')->latest('published_at')->paginate(6)]);
    }
    public function getArticleDetail($slug) {
        $article = Article::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $article->increment('views_count');
        return response()->json(['success' => true, 'data' => $article]);
    }
    public function getVideos() { return response()->json(['success' => true, 'data' => YouTubeVideo::latest()->limit(6)->get()]); }
    public function getServices() { return response()->json(['success' => true, 'data' => Service::where('is_active', true)->get()]); }

    // POST Form Anonim (Otomatis Tervalidasi oleh Form Request)
    public function storeServiceRequest(StoreServiceRequestOrder $request) {
        return response()->json(['success' => true, 'message' => 'Permintaan proyek berhasil dikirim!', 'data' => ServiceRequest::create($request->validated())], 201);
    }
    public function storeMessage(StoreMessageRequest $request) {
        return response()->json(['success' => true, 'message' => 'Pesan berhasil dikirim!', 'data' => Message::create($request->validated())], 201);
    }
}