<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

class MessageController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => Message::latest()->paginate(15)]); }
    public function show(Message $message) {
        if (! $message->is_read) $message->update(['is_read' => true]);
        return response()->json(['success' => true, 'data' => $message]);
    }
    public function destroy(Message $message) { $message->delete(); return response()->json(['success' => true, 'message' => 'Dihapus!']); }
}