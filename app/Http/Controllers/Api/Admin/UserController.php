<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private function guardAdmin(Request $request) { if (! $request->user()->isAdmin()) abort(403, 'Akses khusus Admin.'); }
    
    public function index(Request $request) { $this->guardAdmin($request); return response()->json(['success' => true, 'data' => User::latest()->paginate(10)]); }
    public function show(Request $request, User $user) { $this->guardAdmin($request); return response()->json(['success' => true, 'data' => $user]); }
    
    public function store(StoreUserRequest $request) {
        $this->guardAdmin($request);
        $data = $request->validated(); $data['password'] = Hash::make($data['password']);
        return response()->json(['success' => true, 'data' => User::create($data)], 201);
    }
    
    // public function update(UpdateUserRequest $request, User $user) {
    //     $this->guardAdmin($request);
    //     $data = $request->validated(); 
    //     if (!empty($data['password'])) $data['password'] = Hash::make($data['password']); else unset($data['password']);
    //     $user->update($data); return response()->json(['success' => true, 'data' => $user]);
    // }
    public function update(Request $request, User $user) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,petugas',
            'password' => 'nullable|min:6', // Password opsional saat edit
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); // Jika kosong, jangan ubah password lama
        }

        $user->update($data);
        return response()->json(['success' => true, 'message' => 'Akun berhasil diperbarui!']);
    }

    public function updateProfile(Request $request) {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6',
        ]);

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['success' => false, 'message' => 'Password lama salah!'], 422);
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->save();

        return response()->json(['success' => true, 'message' => 'Profil berhasil diperbarui!']);
    }
    
    public function destroy(Request $request, User $user) {
        $this->guardAdmin($request); if ($request->user()->id === $user->id) abort(400, 'Tidak bisa menghapus akun sendiri.');
        $user->delete(); return response()->json(['success' => true, 'message' => 'Akun dihapus.']);
    }
}