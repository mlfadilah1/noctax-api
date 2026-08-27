<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => ServiceRequest::with('service')->latest()->paginate(15)]); }
    public function updateStatus(Request $request, ServiceRequest $serviceRequest) {
        $request->validate(['status' => 'required|in:pending,reviewed,accepted,rejected,completed']);
        $serviceRequest->update(['status' => $request->status]);
        return response()->json(['success' => true, 'data' => $serviceRequest]);
    }
    public function destroy(ServiceRequest $serviceRequest) 
    { 
        $serviceRequest->delete(); 
        return response()->json([
            'success' => true, 
            'message' => 'Pesanan/Request berhasil dihapus!'
        ]); 
    }
}