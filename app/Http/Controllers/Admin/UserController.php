<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        // Mengambil semua user kecuali admin yang sedang login (biar gak hapus diri sendiri)
        $users = User::where('id', '!=', Auth::id())->latest()->get();
        return view('admin.users', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:user,admin',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'role' => $request->role
        ]);

        return back()->with('success', "Role {$user->name} berhasil diperbarui menjadi {$user->role}.");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Proteksi tambahan: jangan biarkan admin menghapus dirinya sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();

        return back()->with('success', "Pengguna {$user->name} telah berhasil dihapus.");
    }
}
