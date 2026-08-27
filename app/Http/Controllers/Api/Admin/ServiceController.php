<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceCatalogRequest;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index() 
    { 
        return response()->json([
            'success' => true, 
            'data' => Service::latest()->paginate(10)
        ]); 
    }

    public function store(ServiceCatalogRequest $request) 
    { 
        return response()->json([
            'success' => true, 
            'message' => 'Layanan baru berhasil ditambahkan ke katalog.',
            'data' => Service::create($request->validated())
        ], 201); 
    }

    public function show(Service $service) 
    { 
        return response()->json([
            'success' => true, 
            'data' => $service
        ]); 
    }

    public function update(ServiceCatalogRequest $request, Service $service) 
    { 
        $service->update($request->validated()); 
        
        return response()->json([
            'success' => true, 
            'message' => 'Data layanan berhasil diperbarui.',
            'data' => $service
        ]); 
    }

    public function destroy(Service $service) 
    { 
        $service->delete(); 
        
        return response()->json([
            'success' => true, 
            'message' => 'Layanan berhasil dihapus dari katalog!'
        ]); 
    }
}