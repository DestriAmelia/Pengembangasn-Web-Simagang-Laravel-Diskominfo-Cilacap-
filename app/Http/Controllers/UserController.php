<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    // Menampilkan daftar pengguna
    public function index()
    {
        session_start();
        if (!session()->has('id_user')) {
            return redirect()->route('login');
        }


        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    // Menampilkan form untuk membuat pengguna baru
    public function create()
    {
        if (!Session::has('id_user')) {
            return redirect()->route('login');
        }

        return view('users.create');
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:tbl_login,username',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);

        User::create([
            'username' => $request->username,
            'pass'     => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        if (!Session::has('id_user')) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    // Mengupdate data pengguna
    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|unique:tbl_login,username,' . $id,
            'password' => 'nullable|min:6',
            'role'     => 'required',
        ]);

        $user = User::findOrFail($id);

        $data = [
            'username' => $request->username,
            'role'     => $request->role,
        ];

        if ($request->filled('password')) {
            $data['pass'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'User berhasil diupdate.');
    }

    // Menghapus pengguna
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }
}
