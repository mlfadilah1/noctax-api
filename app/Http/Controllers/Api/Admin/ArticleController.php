<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index() 
    { 
        return response()->json([
            'success' => true, 
            'data' => Article::latest()->paginate(10)
        ]); 
    }

    public function store(ArticleRequest $request) 
    { 
        $data = $request->validated();

        // LOGIKA OTOMATIS: Jika status published, isi published_at dengan waktu saat ini
        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        return response()->json([
            'success' => true, 
            'message' => 'Artikel berhasil dibuat.',
            'data' => Article::create($data)
        ], 201); 
    }

    public function show(Article $article) 
    { 
        return response()->json([
            'success' => true, 
            'data' => $article
        ]); 
    }

    public function update(ArticleRequest $request, Article $article) 
    { 
        $data = $request->validated();

        // LOGIKA OTOMATIS: Jika diubah jadi published dan sebelumnya belum pernah di-publish
        if ($data['status'] === 'published' && is_null($article->published_at)) {
            $data['published_at'] = now();
        }

        // Opsional: Jika kamu ingin mengosongkan tanggal saat di-draft kembali
        // if ($data['status'] === 'draft') {
        //     $data['published_at'] = null;
        // }

        $article->update($data); 
        
        return response()->json([
            'success' => true, 
            'message' => 'Artikel berhasil diperbarui.',
            'data' => $article
        ]); 
    }

    public function destroy(Article $article) 
    { 
        $article->delete(); 
        
        return response()->json([
            'success' => true, 
            'message' => 'Artikel berhasil dihapus!'
        ]); 
    }
}