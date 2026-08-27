<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Support\Facades\Storage; // WAJIB DI-IMPORT UNTUK KELOLA FILE

class ProjectController extends Controller
{
    public function index() 
    { 
        return response()->json(['success' => true, 'data' => Project::latest()->paginate(10)]); 
    }

    public function store(ProjectRequest $request) 
    { 
        $data = $request->validated();

        // 1. TANGKAP DAN SIMPAN FILE GAMBAR
        if ($request->hasFile('thumbnail')) {
            // Simpan ke storage/app/public/projects
            $path = $request->file('thumbnail')->store('projects', 'public');
            // Konversi path menjadi URL lengkap dan simpan ke database
            $data['thumbnail_url'] = url('storage/' . $path);
        }

        $project = Project::create($data);
        
        return response()->json(['success' => true, 'data' => $project], 201); 
    }

    public function show(Project $project) 
    { 
        return response()->json(['success' => true, 'data' => $project]); 
    }

    public function update(ProjectRequest $request, Project $project) 
    { 
        $data = $request->validated();

        // 2. CEK JIKA ADMIN MENGGANTI GAMBAR SAAT EDIT
        if ($request->hasFile('thumbnail')) {
            
            // Hapus gambar lama dari server (agar tidak numpuk jadi sampah)
            if ($project->thumbnail_url) {
                // Ekstrak path lokal dari URL penuh
                $oldPath = str_replace(url('storage') . '/', '', $project->thumbnail_url);
                Storage::disk('public')->delete($oldPath);
            }
            
            // Simpan gambar yang baru di-upload
            $path = $request->file('thumbnail')->store('projects', 'public');
            $data['thumbnail_url'] = url('storage/' . $path);
        }

        $project->update($data); 
        
        return response()->json(['success' => true, 'data' => $project]); 
    }

    public function destroy(Project $project) 
    { 
        // 3. JANGAN LUPA HAPUS GAMBAR SAAT PROYEK DIHAPUS
        if ($project->thumbnail_url) {
            $oldPath = str_replace(url('storage') . '/', '', $project->thumbnail_url);
            Storage::disk('public')->delete($oldPath);
        }

        $project->delete(); 
        
        return response()->json(['success' => true, 'message' => 'Dihapus!']); 
    }
}